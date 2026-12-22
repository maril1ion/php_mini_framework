<?php
declare(strict_types=1);

use PDO;
use App\Http\Container\Container;
use App\Database\Database;
use App\Repository\Interface\DeviceRepositoryInterface;
use App\Repository\PdoDeviceRepository;
use App\Entity\Device;
class DBInit
{
	public function __construct(private PDO $pdo) {}
	public function init(): void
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
}

beforeEach(function () {
    $this->container = new Container();
    $this->container->set(PDO::class, function () {
        $pdo = new PDO('sqlite::memory:');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    });
    $this->container->set(Database::class, fn($c) => new Database($c->get(PDO::class)));
    $this->container->set(DeviceRepositoryInterface::class, fn($c) => $c->get(PdoDeviceRepository::class));

    $initializer = new DBInit($this->container->get(PDO::class));
    $initializer->init();

    $this->repository = $this->container->get(DeviceRepositoryInterface::class);

    // Сохраняем тестовое устройство, доступное во всех тестах этого файла:
    $this->testDevice = new Device(
        null,
        'SensorHub',
        'Sector 4',
        'active',
        'Ivan',
        null,
        new \DateTimeImmutable()
    );
    $this->repository->save($this->testDevice);
});

test('it finds device by id', function () {
    $found = $this->repository->findById(1);

    expect($found)->not->toBeNull()
        ->and($found->getId())->toBe(1);
});

test('it finds device by name', function () {
    $found = $this->repository->findByName('SensorHub');

    expect($found)->not->toBeNull()
        ->and($found->getName())->toBe('SensorHub');
});

test('it returns null when device not found', function () {
    $found = $this->repository->findById(999);

    expect($found)->toBeNull();
});
