<?php

declare(strict_types=1);

namespace App\Repository;

use App\Repository\Interface\DeviceRepositoryInterface;
use App\Entity\Device;

final class PdoDeviceRepository extends AbstractRepository implements
	DeviceRepositoryInterface
{
	private function getTableName(): string
	{
		return 'devices';
	}
	/**
	 * @return array<string>
	 */
	private function allowedColumns(): array
	{
		return $this->getAllowedColumns([
			'id',
			'name',
			'location',
			'status',
			'owner',
			'taken_by',
			'created_at',
		]);
	}
	/**
	 * @param array<string, mixed> $data
	 * @return Device
	 */
	protected function hydrate(array $data): Device
	{
		$createdAtString = $data['created_at'] ?? 'now';
		$createdAt = new \DateTimeImmutable($createdAtString);
		return new Device(
			isset($data['id']) ? (int) $data['id'] : null,
			(string) ($data['name'] ?? ''),
			(string) ($data['location'] ?? ''),
			(string) ($data['status'] ?? 'active'),
			(string) ($data['owner'] ?? ''),
			isset($data['taken_by']) ? (string) $data['taken_by'] : null,
			$createdAt
		);
	}
	public function findById(int $id): ?Device
	{
		$result =  $this->mapToFind(
			$this->getTableName(),
			$id,
			'id',
			$this->allowedColumns(),
		);
		if ($result === null) {
			return null;
		}
		/** @var array{id: int, value: float, recorded_at: string, sensor_id: int} $data */
		$data = (array) $result;
		return $this->hydrate($data);
	}
	public function findByName(string $name): ?Device
	{
		$result =  $this->mapToFind(
			$this->getTableName(),
			$name,
			'name',
			$this->allowedColumns(),
		);
		if ($result === null) {
			return null;
		}
		/** @var array{id: int, value: float, recorded_at: string, sensor_id: int} $data */
		$data = (array) $result;
		return $this->hydrate($data);
	}
	public function findByLocation(string $location): ?Device
	{
		$result =  $this->mapToFind(
			$this->getTableName(),
			$location,
			'location',
			$this->allowedColumns(),
		);
		if ($result === null) {
			return null;
		}
		/** @var array{id: int, value: float, recorded_at: string, sensor_id: int} $data */
		$data = (array) $result;
		return $this->hydrate($data);
	}
	public function findByStatus(string $status): ?Device
	{
		$result =  $this->mapToFind(
			$this->getTableName(),
			$status,
			'status',
			$this->allowedColumns(),
		);
		if ($result === null) {
			return null;
		}
		/** @var array{id: int, value: float, recorded_at: string, sensor_id: int} $data */
		$data = (array) $result;
		return $this->hydrate($data);
	}
	public function findByOwner(string $owner): ?Device
	{
		$result =  $this->mapToFind(
			$this->getTableName(),
			$owner,
			'owner',
			$this->allowedColumns(),
		);
		if ($result === null) {
			return null;
		}
		/** @var array{id: int, value: float, recorded_at: string, sensor_id: int} $data */
		$data = (array) $result;
		return $this->hydrate($data);
	}
	public function findByTakenBy(?string $taken_by): ?Device
	{
		$result =  $this->mapToFind(
			$this->getTableName(),
			$taken_by = '',
			'taken_by',
			$this->allowedColumns(),
		);
		if ($result === null) {
			return null;
		}
		/** @var array{id: int, value: float, recorded_at: string, sensor_id: int} $data */
		$data = (array) $result;
		return $this->hydrate($data);
	}
	public function findCreatedAt(?string $createdAt): ?Device
	{
		$result =  $this->mapToFind(
			$this->getTableName(),
			$createdAt,
			'created_at',
			$this->allowedColumns(),
		);
		if ($result === null) {
			return null;
		}
		/** @var array{id: int, value: float, recorded_at: string, sensor_id: int} $data */
		$data = (array) $result;
		return $this->hydrate($data);
	}
	/** @return array<string> */
	public function findAll(string $table): array
	{
		return $this->findByAll($table);
	}

	public function save(Device $device): void
	{
		if ($device->getId() !== null) {
			$this->database->execute(
				'UPDATE ' .
					$this->getTableName() .
					' SET name = :name, location = :location, status = :status, owner = :owner, taken_by = :taken_by, created_at = :created_at WHERE id = :id;',
				[
					':id' => $device->getId(),
					':name' => $device->getName(),
					':location' => $device->getLocation(),
					':status' => $device->getStatus(),
					':owner' => $device->getOwner(),
					':taken_by' => $device->getTakenBy(),
					':created_at' => $device->getCreatedAt(),
				],
			);
		} else {
			$this->database->execute(
				'INSERT INTO ' .
					$this->getTableName() .
					' (name, location, status, owner, taken_by, created_at) VALUES (:name, :location, :status, :owner,:taken_by,:created_at);',
				[
					':name' => $device->getName(),
					':location' => $device->getLocation(),
					':status' => $device->getStatus(),
					':owner' => $device->getOwner(),
					':taken_by' => $device->getTakenBy(),
					':created_at' => $device->getCreatedAt(),
				],
			);
		}
	}
	public function delete(int $id): void
	{
		$this->database->execute(
			'DELETE FROM ' . $this->getTableName() . ' WHERE id = :id;',
			[
				':id' => $id,
			],
		);
	}
}
