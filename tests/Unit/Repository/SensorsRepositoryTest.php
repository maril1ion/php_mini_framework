<?php
declare(strict_types=1);

use PDO;
use App\Http\Container\Container;
use App\Database\Database;
use App\Repository\Interface\SensorsRepositoryInterface;
use App\Repository\PdoSensorRepository;
use App\Entity\Sensors;
class DBInitSensors
{
	public function __construct(private PDO $pdo) {}

	public function initDevice(): void
	{
		$this->pdo->exec("
			CREATE TABLE IF NOT EXISTS devices (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                location TEXT NOT NULL,
                status TEXT NOT NULL DEFAULT 'active',
                owner TEXT NOT NULL,
                taken_by TEXT NULL,
                created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
                UNIQUE (name, location)
                )
        ");
	}
	public function init(): void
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
		SensorsRepositoryInterface::class,
		fn($c) => $c->get(PdoSensorRepository::class),
	);

	$initializer = new DBInitSensors($this->container->get(PDO::class));
	$initializer->initDevice();
	$initializer->init();

	$this->repository = $this->container->get(SensorsRepositoryInterface::class);

	// Сохраняем тестовое устройство, доступное во всех тестах этого файла:
	$this->testSensor = new Sensors(
		null,
		'SensorHub',
		'sensor',
		1.5,
		1.6,
		null,
		null,
		new \DateTimeImmutable(),
		1
	);
	$this->repository->save($this->testSensor);
});

test('it finds sensors by id', function () {
	$found = $this->repository->findById(1);

	expect($found)->not->toBeNull()->and($found->getId())->toBe(1);
});

test('it finds sensors by name', function () {
	$found = $this->repository->findByName('SensorHub');

	expect($found)->not->toBeNull()->and($found->getName())->toBe('SensorHub');
});

test('it finds sensors by unit', function () {
	$found = $this->repository->findByUnit('sensor');

	expect($found)->not->toBeNull()->and($found->getUnit())->toBe('sensor');
});

test('it returns null when device not found', function () {
	$found = $this->repository->findById(999);

	expect($found)->toBeNull();
});
