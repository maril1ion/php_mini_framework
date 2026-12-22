<?php
declare(strict_types=1);

use PDO;
use App\Http\Container\Container;
use App\Database\Database;
use App\Repository\Interface\TelementryRepositoryInterface;
use App\Repository\PdoTelemetryRepository;
use App\Entity\TelemetryLog;
class DBInitTelemetry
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
	public function init(): void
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
		TelementryRepositoryInterface::class,
		fn($c) => $c->get(PdoTelemetryRepository::class),
	);

	$initializer = new DBInitTelemetry($this->container->get(PDO::class));
	$initializer->initSensors();
	$initializer->init();

	$this->repository = $this->container->get(TelementryRepositoryInterface::class);

	// Сохраняем тестовое устройство, доступное во всех тестах этого файла:
	$this->testSensor = new TelemetryLog(
		null,
		2,
		new \DateTimeImmutable(),
		1
	);
	$this->repository->save($this->testSensor);
});

test('it finds sensors by id', function () {
	$found = $this->repository->findById(1);

	expect($found)->not->toBeNull()->and($found->getId())->toBe(1);
});

test('it finds telemetry by value', function () {
	$found = $this->repository->findByValue(2.0);

	expect($found)->not->toBeNull()->and($found->getValue())->toBe(2.0);
});

test('it returns null when telemetry not found', function () {
	$found = $this->repository->findById(999);

	expect($found)->toBeNull();
});
