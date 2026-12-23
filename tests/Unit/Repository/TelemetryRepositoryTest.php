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
function createTestTelemetryRepository(): TelementryRepositoryInterface
{
	$container = new Container();
	$container->set(PDO::class, function () {
		$pdo = new PDO('sqlite::memory:');
		$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
		return $pdo;
	});
	$container->set(Database::class, fn($c) => new Database($c->get(PDO::class)));
	$container->set(
		TelementryRepositoryInterface::class,
		fn($c) => $c->get(PdoTelemetryRepository::class),
	);

	$initializer = new DBInitTelemetry($container->get(PDO::class));
	$initializer->initSensors();
	$initializer->init();

	return $container->get(TelementryRepositoryInterface::class);
}

test('it finds sensors by id', function () {
	$repository = createTestTelemetryRepository();
	// Подготовка данных прямо в тесте
	$testSensor = new TelemetryLog(null, 2.0, new \DateTimeImmutable(), 1);
	$repository->save($testSensor);

	$found = $repository->findById(1);
	assert($found instanceof TelemetryLog);

	expect($found)->not->toBeNull();
  expect($found->getId())->toBe(1);
});

test('it finds telemetry by value', function () {
	$repository = createTestTelemetryRepository();
	$testSensor = new TelemetryLog(null, 2.0, new \DateTimeImmutable(), 1);
	$repository->save($testSensor);

	$found = $repository->findByValue(2.0);

	assert($found instanceof TelemetryLog);
	expect($found)->not->toBeNull();
	expect($found->getValue())->toBe(2.0);
});

test('it returns null when telemetry not found', function () {
	$repository = createTestTelemetryRepository();
	// Подготовка данных прямо в тесте
	$testSensor = new TelemetryLog(null, 2.0, new \DateTimeImmutable(), 1);
	$repository->save($testSensor);
	$found = $repository->findById(999);

	expect($found)->toBeNull();
});
test('delete this database', function () {
	$repository = createTestTelemetryRepository();
	// Подготовка данных прямо в тесте
	$log = new TelemetryLog(null, 15.0, new \DateTimeImmutable(), 1);
	$repository->save($log);
	$repository->delete(1);
	$found = $repository->findById(1);

	expect($found)->toBeNull();
});
test('ist finds saveButch', function () {
	$rawData = [
		[
			'value' => 25.5,
			'recorded_at' => '2026-12-17 10:00:00',
			'sensor_id' => 1,
		],
		[
			'value' => 26.0,
			'recorded_at' => '2026-12-17 10:01:00',
			'sensor_id' => 1,
		],
	];

	$logs = [];
	foreach ($rawData as $item) {
    $logs[] = new TelemetryLog(
        null,
        (float) $item['value'],
        new \DateTimeImmutable($item['recorded_at']),
        (int) $item['sensor_id']
    );
	}

	$repository = createTestTelemetryRepository();
	$repository->saveBath($logs);

	$found = $repository->findByValue(25.5);

	assert($found instanceof TelemetryLog);
	expect($found)->not->toBeNull();
	expect($found->getValue())->toBe(25.5);
});

test('it saves multiple telemetry logs', function () {
	$repository = createTestTelemetryRepository();
	$logOld = new TelemetryLog(null, 15.0, new \DateTimeImmutable(), 1);
	$logNew = new TelemetryLog(null, 20.0, new \DateTimeImmutable(), 1);
	$repository->save($logOld);
	$repository->save($logNew);

	// Ищем последние добавленные записи (или проверяем по тем ID, которые реально создались)
	// Если в beforeEach уже была 1 запись, то новые получили ID 2 и 3:
	$found1 = $repository->findById(2);
	$found2 = $repository->findById(3);

	assert($found1 instanceof TelemetryLog);
	assert($found2 instanceof TelemetryLog);
	expect($found1)->not->toBeNull();
	expect($found1->getValue())->toBe(15.0);
	expect($found2)->not->toBeNull();
	expect($found2->getValue())->toBe(20.0);
});
