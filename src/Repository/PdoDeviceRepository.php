<?php
declare(strict_types=1);
namespace App\Repository;
use App\Database\Database;
use App\Repository\Interface\DeviceRepositoryInterface;
use App\Entity\Device;
class PdoDeviceRepository extends AbstractRepository implements
	DeviceRepositoryInterface
{
	private string $tableName = 'devices';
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

	protected function hydrate(array $data): Device
	{
		return new Device(
			(int) $data['id'],
			$data['name'],
			$data['location'],
			$data['status'],
			$data['owner'],
			$data['taken_by'],
			$data['created_at'],
		);
	}
	public function findById(int $id): ?Device
	{
		return $this->mapToFind($this->tableName, $id, 'id', $this->allowedColumns());
	}
	public function findByName(string $name): ?Device
	{
		return $this->mapToFind($this->tableName, $name, 'name', $this->allowedColumns());
	}
	public function findByLocation(string $location): ?Device
	{
		return $this->mapToFind($this->tableName, $location, 'location', $this->allowedColumns());
	}
	public function findByStatus(string $status): ?Device
	{
		return $this->mapToFind($this->tableName, $status, 'status', $this->allowedColumns());
	}
	public function findByOwner(string $owner): ?Device
	{

		return $this->mapToFind($this->tableName, $owner, 'owner', $this->allowedColumns());

	}
	public function findByTakenBy(?string $taken_by): ?Device
	{

		return $this->mapToFind($this->tableName, $taken_by = '', 'taken_by', $this->allowedColumns());

	}
	public function findCreatedAt(?string $createdAt): ?Device
	{

		return $this->mapToFind($this->tableName, $createdAt = '', 'created_at', $this->allowedColumns());

	}

	public function save(Device $device): void {}
	public function delete(int $int): void {}
}
