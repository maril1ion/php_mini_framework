<?php
declare(strict_types=1);

namespace App\Http\Controller;

use App\Entity\Alarm;
use App\Http\Response;
use App\Http\Route\Route;
use App\Http\Request;
use App\Repository\Interface\AlarmsRepositoryInterface;
use PDOException;

final class AlarmsController
{
	public function __construct(private AlarmsRepositoryInterface $repository) {}

	/**
	 * @param array<string,string> $params
	 */
	#[Route(path: '/alarms', methods: ['GET'])]
	public function show(Request $request, array $params): Response
	{
		$user = $this->repository->findAll('alarms');
		if ($user === []) {
			return Response::json(['error' => 'User not found'], 404);
		}
		$params = [
			'all' => $user,
		];
		return Response::json($params);
	}
	/**
	 * @param array<string,string> $params
	 */
	#[Route(path: '/alarms/create', methods: ['POST'])]
	public function store(Request $request, array $params): Response
	{
		$sensor_id = $request->post('sensor_id');
		$type = $request->post('type');
		$telemetryLogId = $request->post('telemetry_log_id');
		$status = $request->post('status') ?? 'active';
		if (empty($status)) {
			$status = 'active';
		}
		$value = $request->post('value');
		$threshold = $request->post('threshold');
		$message = $request->post('message');
		$acknowledgedBy = $request->post('acknowledged_by');
		$resolved_at = $request->post('resolved_at');
		$created_input = $request->post('created_at');
				$created_at = $created_input
					? new \DateTimeImmutable($created_input)
					: new \DateTimeImmutable('now', new \DateTimeZone('UTC'));
		if ($sensor_id === null || $type === null) {
			return Response::json(['error' => 'Invalid data'], 400);
		}

		$newAlarm = new Alarm(
    null,
    (int) $sensor_id,
    $type,
    $telemetryLogId !== null ? (int) $telemetryLogId : null,
    $value !== null ? (float) $value : null,
    $threshold !== null ? (float) $threshold : null,
    $message ?? '',
    $status,
    $acknowledgedBy,
    $created_at,
    $resolved_at
		);
		try {
			$this->repository->save($newAlarm);
		} catch (PDOException $e) {
			return Response::json(['error' => 'Alarm was created'], 400);
		}
		return Response::json(['message' => 'Alarm created ' . $type], 201);
	}
	/**
	 * @param array<string,string> $params
	 */
	#[Route(path: '/alarms/{type}', methods: ['GET'])]
	public function findByType(Request $request, array $params): Response
	{
		$type = $params['type'] ?? null;
		if ($type === null) {
			return Response::json(['error' => 'Parameter "type" is required'], 400);
		}

		$alarms = $this->repository->findByType($type);
		if ($alarms === null) {
			return Response::json(['error' => 'User not found'], 404);
		}

		return Response::json(['alarm' => $alarms]);

	}
}
