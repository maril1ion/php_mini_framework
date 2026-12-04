<?php
declare(strict_types=1);
namespace App\Repository;
use App\Database\Database;
use App\Repository\DeviceRepositoryInterface;
use App\Entity\Device;
class PdoDeviceRepository implements DeviceRepositoryInterface
{
	private Database $database;
	public function __construct(Database $database)
	{
		return $this->database;
	}

	private function mapToFind(string $valueSQL, string|int $value): ?Device
	{
		$allowedColumns = [
			'id',
			'name',
			'location',
			'status',
			'owner',
			'taken_by',
			'created_at',
		];
		if (!in_array($valueSQL, $allowedColumns, true)) {
			throw new \InvalidArgumentException(
				"Invalid device not found: $valueSQL",
			);
		} else {
			$row = $this->database->query(
				"SELECT * FROM devices WHERE $valueSQL = :$valueSQL;",
				[
					":{$valueSQL}" => $value,
				],
			);
		}
		if (empty($row)) {
			return null;
		}
		$data = $row[0];
		return $this->hydrate($data);
	}

	private function hydrate(array $data): Device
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
		return $this->mapToFind('id', $id);
	}
	public function findByName(string $name): ?Device
	{
		return $this->mapToFind('name', $name);
	}
	public function findByLocation(string $location): ?Device
	{
		return $this->mapToFind('location', $location);
	}
	public function findByStatus(string $status): ?Device
	{
		return $this->mapToFind('status', $status = 'active');
	}
	public function findByOwner(string $owner): ?Device
	{
		return $this->mapToFind('owner', $owner);
	}
	public function findByTakenBy(?string $taken_by): ?Device
	{
		return $this->mapToFind('taken_by', $taken_by = '');
	}
	public function findCreatedAt(?string $createdAt): ?Device
	{
		return $this->mapToFind('created_at', $createdAt = '');
	}
	public function findAll(): array
	{
		$devices = [];
		$row = $this->database->query('SELECT * FROM devices');
		foreach ($row as $newObject) {
			$devices[] = $this->hydrate($newObject);
		}
		return $devices;
	}
	public function save(Device $device): void {}
	public function delete(int $int): void {}
}
