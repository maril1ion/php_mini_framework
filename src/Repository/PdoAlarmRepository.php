<?php

declare(strict_types=1);

namespace App\Repository;

use App\Repository\Interface\AlarmsRepositoryInterface;
use App\Entity\Alarm;

final class PdoAlarmRepository extends AbstractRepository implements
AlarmsRepositoryInterface
{
	private function getTableName(): string
	{
		return 'alarms';
	}
	/*
	 * @return array<string>
	 */
	private function allowedColumns(): array
	{
		return $this->getAllowedColumns([
			'id',
			'sensor_id',
			'telemetry_log_id',
			'value',
			'threshold',
			'message',
			'status',
			'acknowledged_by',
			'created_at',
			'resolved_at',
		]);
	}

	protected function hydrate(array $data): Alarm
	{
		$createdAtString = $data['created_at'] ?? 'now';
		$createdAt = new \DateTimeImmutable($createdAtString);
		return new Alarm(
			isset($data['id']) ? (int) $data['id'] : null,
			(int) ($data['sensor_id'] ?? 0),
			(string) ($data['type'] ?? ''),
			isset($data['telemetry_log_id']) ? (int) $data['telemetry_log_id'] : 0,
			isset($data['value']) ? (int) $data['value'] : null,
			isset($data['threshold']) ? (int) $data['threshold'] : null,
			(string) ($data['message'] ?? ''),
			(string) ($data['status'] ?? 'active'),
			isset($data['acknowledged_by']) ? (string) $data['acknowledged_by'] : null,
			$createdAt,
			isset($data['resolved_at']) ? (string) $data['resolved_at'] : null,
		);
	}
	public function findById(int $id): ?Alarm
	{
		return $this->mapToFind(
			$this->getTableName(),
			$id,
			'id',
			$this->allowedColumns(),
		);
	}

	public function findWithDevice(int $sensor_id): ?array
		{
			$sql = "SELECT alarms.*, ssensors.name AS sensors_name
            FROM alarms
            JOIN sensors ON alarms.sensors_id = sensors.id
            WHERE alarms.sensor_id = :sensor_id;";

            $rows = $this->database->query($sql, [':sensor_id' => $sensor_id]);

			if (empty($rows)) {
				return null;
			}

			return [
				'sensor' => $this->hydrate($rows[0]),
				'sensors_name' => $rows[0]['sensors_name'],
			];
		}

		public function findByType(string $status): ?Device
		{
			return $this->mapToFind(
				$this->getTableName(),
				$status,
				'status',
				$this->allowedColumns(),
			);
		}
		public function findByStatus(string $status): ?Device
		{
			return $this->mapToFind(
				$this->getTableName(),
				$status,
				'status',
				$this->allowedColumns(),
			);
		}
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
