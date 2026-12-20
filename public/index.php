<?php
declare(strict_types=1);
use App\Http\Request;
use App\Http\Router;
use App\Http\Controller\UserController;
use App\Http\Controller\PostController;
use App\Http\Controller\GetController;
use App\Http\Container\Container;
use App\Database\Database;
use App\Database\GridPulseInitializer;
use App\Http\Controller\AlarmsController;
use App\Http\Controller\DatabaseController;
use App\Http\Controller\DeviceDatabaseController;
use App\Http\Controller\SensorDatabaseController;
use App\Http\Controller\TelemetryLogController;
use App\Repository\Interface\AlarmsRepositoryInterface;
use App\Repository\Interface\DeviceRepositoryInterface;
use App\Repository\Interface\SensorsRepositoryInterface;
use App\Repository\Interface\TelementryRepositoryInterface;
use App\Repository\PdoAlarmRepository;
use App\Repository\PdoDeviceRepository;
use App\Repository\PdoSensorRepository;
use App\Repository\PdoTelemetryRepository;

require __DIR__ . '/../vendor/autoload.php';
$request = Request::fromGlobals();
$container = new Container();
$container->set(PDO::class, function () {
    $dbPath = __DIR__ . '/../var/database.sqlite';
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    return $pdo;
});
$container->set(Database::class, function ($c) {return new Database($c->get(PDO::class));});
$container->set(DeviceRepositoryInterface::class, fn($c) => $c->get(PdoDeviceRepository::class));
$container->set(SensorsRepositoryInterface::class, fn($c) => $c->get(PdoSensorRepository::class));
$container->set(TelementryRepositoryInterface::class, fn($c) => $c->get(PdoTelemetryRepository::class));
$container->set(AlarmsRepositoryInterface::class, fn($c) => $c->get(PdoAlarmRepository::class));

$initializer = new GridPulseInitializer($container->get(PDO::class));
$initializer->init();
$router = new Router($container);
$router->registerController([
	UserController::class,
	PostController::class,
	GetController::class,
	DatabaseController::class,
	DeviceDatabaseController::class,
	SensorDatabaseController::class,
	TelemetryLogController::class,
	AlarmsController::class
]);
$response = $router->dispatch($request);
$response->send();
