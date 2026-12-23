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
test('Create database', function () {
	//init and include DB
	$container = new Container();
	$container->set(PDO::class, function () {
    $dbPath = __DIR__ . '/../../../var/database.sqlite';
    $pdo = new PDO('sqlite::memory:');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    return $pdo;
	});
	$container->set(Database::class, function ($c) {return new Database($c->get(PDO::class));});
	$container->set(DeviceRepositoryInterface::class, fn($c) => $c->get(PdoDeviceRepository::class));

	$initializer = new DBInit($container->get(PDO::class));
	$initializer->init();
	//test
	$device = new Device(null, 'TestName', 'Test Location', 'Test Status', 'Test Owner', null, new \DateTimeImmutable('now'));

	$deviceRepository = $container->get(DeviceRepositoryInterface::class);
	$deviceRepository->save($device);

	$findById = $deviceRepository ->findById(1);
	$findByName = $deviceRepository->findByName('TestName');
	// Id
	expect($findById) ->not->toBeNull()
	-> and($findById ->getId())->toBe(1);
	// Name
	expect($findByName) ->not->toBeNull()
		-> and($findByName ->getName())->toBe('TestName');
});
