<?php
declare(strict_types=1);

namespace App\Http\Controller;

use App\Entity\Device;
use App\Http\Response;
use App\Http\Route\Route;
use App\Http\Request;
use App\Repository\Interface\DeviceRepositoryInterface;
use PDOException;

final class GridPulseDatabaseController
{
	public function __construct(
		private DeviceRepositoryInterface $deviceRepository,
	) {}

	/**
	 * @param array<string,string> $params
	 */
	#[Route(path: '/gridpulse', methods: ['GET'])]
	public function show(Request $request, array $params): Response
	{
		$user = $this->deviceRepository->findAll('devices');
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
	#[Route(path: '/devices/create', methods: ['POST'])]
	public function store(Request $request, array $params): Response
	{

		$name = $request->post('name');
		$location = $request->post('location');
		$status = $request->post('status');
		if (empty($status)) {
    $status = 'active';
		}
		$owner = $request->post('owner');
		$taken_by = $request->post('taken_by');
		$created_input = $request->post('created_at');
		$created_at = $created_input
    ? new \DateTimeImmutable($created_input)
    : new \DateTimeImmutable('now', new \DateTimeZone('UTC'));
		if ($name === null || $location === null || $status === null || $owner === null) {
			return Response::json(['error' => 'Invalid data'], 400);
		}

		$newUser = new Device(null, $name, $location, $status, $owner, null, $created_at);
		try {
		$this->deviceRepository->save($newUser);
		}catch(PDOException $e) {
			return Response::json(['error' => 'User was created', 400]);
		}
		return Response::json(['message' => 'User created ' . $name], 201);
	}
	/**
	 * @param array<string,string> $params
	 */
	#[Route(path: '/devices/name/{name}', methods: ['GET'])]
	public function findByNanme(Request $request, array $params): Response
	{
		$name = $params['name'] ?? null;
		if ($name === null) {
			return Response::json(['error' => 'Parameter "name" is required'], 400);
		}

		$device = $this->deviceRepository->findByName($name);
		if ($device === null) {
			return Response::json(['error' => 'User not found'], 404);
		}
		$params = [
			'id' => $device->getId(),
			'name' => $device->getName(),
			'location' => $device->getLocation(),
			'status' => $device ->getStatus(),
			'owner' => $device->getOwner(),
			'taken_by' => $device->getTakenBy(),
			'created_at' => $device->getCreatedAt()
		];
		return Response::json($params);
	}
}
