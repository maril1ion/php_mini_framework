<?php
declare(strict_types=1);

namespace App\Http\Controller;

use App\Entity\Sensors;
use App\Http\Response;
use App\Http\Route\Route;
use App\Http\Request;
use App\Repository\Interface\SensorsRepositoryInterface;
use PDOException;

final class SensorDatabaseController
{
	public function __construct(
		private SensorsRepositoryInterface $sensorRepository,
	) {}

	/**
	 * @param array<string,string> $params
	 */
	#[Route(path: '/sensors', methods: ['GET'])]
	public function show(Request $request, array $params): Response
	{
		$user = $this->sensorRepository->findAll('sensors');
		if ($user === []) {
			return Response::json(['error' => 'Sensor not found'], 404);
		}
		$params = [
			'all' => $user,
		];
		return Response::json($params);
	}
	/**
	 * @param array<string,string> $params
	 */
	#[Route(path: '/sensors/create', methods: ['POST'])]
	public function store(Request $request, array $params): Response
	{
		$name = $request->post('name');
		$unit = $request->post('unit');
		$warning = $request->post('warning_threshold');
		$critical = $request->post('critical_threshold');
		$lastAt = $request->post('last_seen_at');
		$lastManual = $request->post('last_seen_manual');
		$created_input = $request->post('created_at');
		$created_at = $created_input
			? new \DateTimeImmutable($created_input)
			: new \DateTimeImmutable('now', new \DateTimeZone('UTC'));
		$deviceId = $request->post('device_id');
		if ($name === null || $unit === null || $deviceId === null) {
			return Response::json(['error' => 'Invalid data'], 400);
		}

		$new = new Sensors(
			null,
			$name,
			$unit,
			$warning !== null ? (float) $warning : null,
			$critical !== null ? (float) $critical : null,
			$lastAt,
			$lastManual,
			$created_at,
			(int) $deviceId,
		);
		try {
			$this->sensorRepository->save($new);
		} catch (PDOException $e) {
			return Response::json(['error' => 'User was created'], 400);
		}
		return Response::json(['message' => 'User created ' . $name], 201);
	}
	/**
	 * @param array<string,string> $params
	 */
	#[Route(path: '/sensors/{name}', methods: ['GET'])]
	public function findByNanme(Request $request, array $params): Response
	{
		$name = $params['name'] ?? null;
		if ($name === null) {
			return Response::json(['error' => 'Parameter "name" is required'], 400);
		}

		$sensors = $this->sensorRepository->findAllByName($name);
		if ($sensors === []) {
			return Response::json(['error' => 'Sensors not found'], 404);
		}

		// Просто отдаем найденный массив объектов!
		// PHP сам вызовет jsonSerialize() у каждого датчика в массиве!
		return Response::json(['sensors' => $sensors]);
	}
	/**
     * @param array<string, mixed> $params
     * @return Response
     */
	#[Route(path: '/sensors/devices/{device_id}', methods: ['GET'])]
	public function findByWithDevice(Request $request, array $params): Response
	{
		$id = $params['device_id'] ?? null;
		if ($id === null) {
			return Response::json(['error' => 'Parameter "device_id" is required'], 400);
		}


		$sensors = $this->sensorRepository->findWithDevice((int) $id);

		if ($sensors === []) {
			return Response::json(['error' => 'Sensors not found'], 404);
		}

		// Просто отдаем найденный массив объектов!
		// PHP сам вызовет jsonSerialize() у каждого датчика в массиве!
		return Response::json(['sensors' => $sensors]);
	}
}
