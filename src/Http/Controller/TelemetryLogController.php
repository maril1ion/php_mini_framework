<?php
declare(strict_types=1);

namespace App\Http\Controller;

use App\Entity\TelemetryLog;
use App\Http\Response;
use App\Http\Route\Route;
use App\Http\Request;
use App\Repository\Interface\TelementryRepositoryInterface;
use PDOException;

final class TelemetryLogController
{
	public function __construct(
		private TelementryRepositoryInterface $telemetry,
	) {}

	/**
	 * @param array<string,string> $params
	 */
	#[Route(path: '/telemetry', methods: ['GET'])]
	public function show(Request $request, array $params): Response
	{
		$user = $this->telemetry->findAll('telemetry_logs');
		if ($user === []) {
			return Response::json(['error' => 'Telemetry not found'], 404);
		}
		$params = [
			'all' => $user,
		];
		return Response::json($params);
	}
	/**
	 * @param array<string,string> $params
	 */
	#[Route(path: '/telemetry/create', methods: ['POST'])]
	public function store(Request $request, array $params): Response
	{
		$value = $request->post('value');
		$recordedAt = $request->post('recorded_at');
		$recorded = $recordedAt
			? new \DateTimeImmutable($recordedAt)
			: new \DateTimeImmutable('now', new \DateTimeZone('UTC'));
		$sensorId = $request->post('sensor_id');
		if ($value === null || $sensorId === null) {
			return Response::json(['error' => 'Invalid data'], 400);
		}

		$new = new TelemetryLog(
			null,
			(float) $value,
			$recorded,
			(int) $sensorId,
		);
		try {
			$this->telemetry->save($new);
		} catch (PDOException $e) {
			return Response::json(['error' => 'User was created'], 400);
		}
		return Response::json(['message' => 'User created ' . $sensorId], 201);
	}

	#[Route(path: '/telemetry/sensors/{sensor_id}', methods: ['GET'])]
	public function findByWithSensors(Request $request, array $params): Response
	{
		$id = $params['sensor_id'] ?? null;
		if ($id === null) {
			return Response::json(['error' => 'Parameter "device_id" is required'], 400);
		}

		$sensors = $this->telemetry->findWithSensors((int) $id);

		if ($sensors === []) {
			return Response::json(['error' => 'Sensors not found'], 404);
		}
		return Response::json(['sensors' => $sensors]);
	}

	#[Route(path: '/telemetry/batch', methods: ['POST'])]
	public function storeBatch(Request $request): Response {
		$data = $request->json();
  	if (!is_array($data)) {
        return Response::json(['error' => 'Array expected'], 400);
    }
    $logs = [];
       foreach ($data as $item) {
           // 2. Создаем объекты TelemetryLog для каждого элемента пачки
           // Важно: здесь мы используем те же имена ключей, которые присылает эмулятор
           $logs[] = new TelemetryLog(
               null,
               (float) ($item['value'] ?? 0.0),
               new \DateTimeImmutable($item['recorded_at'] ?? 'now'),
               (int) ($item['sensor_id'] ?? 0)
           );
       }

       // 3. Вызываем один метод, который сделает один SQL запрос
       try {
           $this->telemetry->saveBath($logs);
       } catch (\PDOException $e) {
           return Response::json(['error' => 'Failed to save batch: ' . $e->getMessage()], 500);
       }

       return Response::json(['message' => count($logs) . ' logs ingested successfully'], 201);
	}
}
