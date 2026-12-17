<?php
declare(strict_types=1);

namespace App\Http\Controller;

use App\Http\Response;
use App\Http\Route\Route;
use App\Http\Request;
use App\Repository\Interface\DeviceRepositoryInterface;
use App\Repository\Interface\SensorsRepositoryInterface;
use App\Repository\Interface\TelementryRepositoryInterface;
final class DatabaseController
{
	public function __construct(
	private DeviceRepositoryInterface $deviceRepository,
	private SensorsRepositoryInterface $sensorRepository,
	private TelementryRepositoryInterface $telemetry,
	) {}

	/**
	 * @param array<string,string> $params
	 */
	#[Route(path: '/database', methods: ['GET'])]
	public function show(Request $request, array $params): Response
	{
		$devices = $this->deviceRepository->findAll("devices");
		$sensors = $this->sensorRepository->findAll("sensors");
		$telemetry = $this->telemetry->findAll("telemetry_logs");
		if ($devices === []|| $sensors === []|| $telemetry === []) {
			return Response::json(['error' => 'Database not found'], 404);
		}
		$params = [
			'all_Devices' => $devices,
			'all_Sensros' => $sensors,
			'all_Telemetry' => $telemetry,
		];
		return Response::json($params);
	}

}
