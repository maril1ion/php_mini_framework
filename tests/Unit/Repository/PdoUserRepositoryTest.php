<?php
declare(strict_types=1);

use PDO;
use App\Http\Container\Container;
use App\Database\Database;
use App\Repository\UserRepositoryInterface;
use App\Repository\PdoUserRepository;
use App\Entity\User;
class DBInit
{
	public function __construct(private PDO $pdo) {}
	public function init(): void
	{
		$this->pdo->exec('
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT NOT NULL
            );
        ');
	}
}
test('Create databse', function () {
	//init and include DB
	$container = new Container();
	$container->set(PDO::class, function () {
    $dbPath = __DIR__ . '/../../../var/database.sqlite';
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    return $pdo;
	});
	$container->set(Database::class, function ($c) {return new Database($c->get(PDO::class));});
	$container->set(UserRepositoryInterface::class, fn($c) => $c->get(PdoUserRepository::class));

	$initializer = new DBInit($container->get(PDO::class));
	$initializer->init();

	//test
	$user = new User(null, 'Test', 'Test@ex.com');

	$userRepository = $container->get(UserRepositoryInterface::class);
	$userRepository->save($user);

	$findByName = $userRepository->findByName('Test');
	expect($findByName) ->not->toBeNull()
	-> and($findByName ->getEmail())->toBe('Test@ex.com');
});
