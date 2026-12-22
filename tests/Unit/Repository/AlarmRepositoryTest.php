<?php
declare(strict_types=1);

use PDO;
use App\Http\Container\Container;
use App\Database\Database;
use App\Repository\Interface\AlarmsRepositoryInterface;
use App\Repository\PdoAlarmRepository;
use App\Entity\Alarm;
class DBInitAlarm
{
	public function __construct(private PDO $pdo) {}

	public function initSensors(): void
	{
		$this->pdo->exec("
		CREATE TABLE IF NOT EXISTS sensors (
						id INTEGER PRIMARY KEY AUTOINCREMENT,
						name TEXT NOT NULL,
						unit TEXT NOT NULL,
						warning_threshold REAL NULL,
						critical_threshold REAL NULL,
						last_seen_at TEXT NULL,
						last_seen_manual TEXT NULL,
						created_at TEXT DEFAULT CURRENT_TIMESTAMP,
						device_id INTEGER NOT NULL,
						UNIQUE (device_id, name),
						FOREIGN KEY (device_id) REFERENCES devices(id) ON DELETE RESTRICT
						);
        ");
	}
	public function initTelemetry(): void
	{
		$this->pdo->exec("
		CREATE TABLE IF NOT EXISTS telemetry_logs (
       			id INTEGER PRIMARY KEY AUTOINCREMENT,
           	value REAL NOT NULL,
           	recorded_at TEXT NOT NULL,
           	sensor_id INTEGER NOT NULL,
            FOREIGN KEY (sensor_id) REFERENCES sensors(id) ON DELETE RESTRICT
       );
        ");
	}
	public function init(): void
	{
		$this->pdo->exec("
		CREATE TABLE IF NOT EXISTS alarms (
						    id INTEGER PRIMARY KEY AUTOINCREMENT,
						    sensor_id INTEGER NOT NULL,
								type TEXT NOT NULL,
								telemetry_log_id INTEGER NULL,
								value REAL NULL,
								threshold REAL NULL,
								message TEXT NULL,
								status TEXT DEFAULT 'active',
								acknowledged_by TEXT NULL,
								created_at TEXT DEFAULT CURRENT_TIMESTAMP,
								resolved_at TEXT NULL,
								FOREIGN KEY (sensor_id) REFERENCES sensors(id) ON DELETE RESTRICT,
							  FOREIGN KEY (telemetry_log_id) REFERENCES telemetry_logs(id) ON DELETE SET NULL
    );
       ");
	}
}

beforeEach(function () {
	$this->container = new Container();
	$this->container->set(PDO::class, function () {
		$pdo = new PDO('sqlite::memory:');
		$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
		return $pdo;
	});
	$this->container->set(
		Database::class,
		fn($c) => new Database($c->get(PDO::class)),
	);
	$this->container->set(
		AlarmsRepositoryInterface::class,
		fn($c) => $c->get(PdoAlarmRepository::class),
	);

	$initializer = new DBInitAlarm($this->container->get(PDO::class));
	$initializer->initSensors();
	$initializer->initTelemetry();
	$initializer->init();

	$this->repository = $this->container->get(AlarmsRepositoryInterface::class);

	// Сохраняем тестовое устройство, доступное во всех тестах этого файла:
	$this->testSensor = new Alarm(
		null,
		1,
		'SensorHub',
		1,
		null,
		null,
		'Hub',
		'active',
		null,
		new \DateTimeImmutable(),
		null
	);
	$this->repository->save($this->testSensor);
});

test('it finds sensors by id', function () {
	$found = $this->repository->findById(1);

	expect($found)->not->toBeNull()->and($found->getId())->toBe(1);
});

test('it finds alarm by type', function () {
	$found = $this->repository->findByType('SensorHub');

	expect($found)->not->toBeNull()->and($found->getType())->toBe('SensorHub');
});
