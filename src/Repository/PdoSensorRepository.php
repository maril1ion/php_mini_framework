<?php

declare(strict_types=1);

namespace App\Repository;

use App\Repository\Interface\SensorsRepositoryInterface;
use App\Entity\Sensors;

final class PdoSensorRepository extends AbstractRepository implements
	SensorsRepositoryInterface
{
	private function getTableName(): string
	{
		return 'sensors';
	}
	/**
	 * @return array<string> allowedColumns
	 */
	private function allowedColumns(): array
	{
		return $this->setAllowedColumns([
			'id',
			'name',
			'unit',
			'warning_threshold',
			'critical_threshold',
			'last_seen_at',
			'last_seen_manual',
			'created_at',
			'device_id',
		]);
	}
	/**
 * @param array<string, mixed> $data
	 * @return Sensors
	 */
	protected function hydrate(array $data): Sensors
	{
		$createdAtString = $data['created_at'] ?? 'now';
		$createdAt = new \DateTimeImmutable($createdAtString);
		return new Sensors(
			isset($data['id']) ? (int) $data['id'] : null,
			(string) ($data['name'] ?? ''),
			(string) ($data['unit'] ?? ''),
			isset($data['warning_threshold'])
				? (float) $data['warning_threshold']
				: null,
			isset($data['critical_threshold'])
				? (float) $data['critical_threshold']
				: null,
			isset($data['last_seen_at']) ? (string) $data['last_seen_at'] : null,
			isset($data['last_seen_manual'])
				? (string) $data['last_seen_manual']
				: null,
			$createdAt,
			(int) ($data['device_id'] ?? 0),
		);
	}
	public function findById(int $id): ?Sensors
	{
		$result = $this->mapToFind(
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
	public function findByName(string $name): ?Sensors
	{
		$result = $this->mapToFind(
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

	/**
     * @return array<\App\Entity\Sensors>
     */
	public function findAllByName(string $name): array
	{
		/** @var array<\App\Entity\Sensors> */
		return $this->mapToFindAll(
			$this->getTableName(),
			$name,
			'name',
			$this->allowedColumns(),
		);

	}

	public function findByUnit(string $unit): ?Sensors
	{
		$result = $this->mapToFind(
			$this->getTableName(),
			$unit,
			'unit',
			$this->allowedColumns(),
		);
		if ($result === null) {
			return null;
		}
		/** @var array{id: int, value: float, recorded_at: string, sensor_id: int} $data */
		$data = (array) $result;
		return $this->hydrate($data);
	}
	public function findByWarning(?float $warning_threshhold): ?Sensors
	{
		$result = $this->mapToFind(
			$this->getTableName(),
			$warning_threshhold,
			'warning_threshold',
			$this->allowedColumns(),
		);
		if ($result === null) {
			return null;
		}
		/** @var array{id: int, value: float, recorded_at: string, sensor_id: int} $data */
		$data = (array) $result;
		return $this->hydrate($data);
	}

	public function findByCritical(?float $critical_threshhold): ?Sensors
	{
		$result = $this->mapToFind(
			$this->getTableName(),
			$critical_threshhold,
			'critical_threshold',
			$this->allowedColumns(),
		);
		if ($result === null) {
			return null;
		}
		/** @var array{id: int, value: float, recorded_at: string, sensor_id: int} $data */
		$data = (array) $result;
		return $this->hydrate($data);
	}
	public function findByLastSeenAt(?string $last_seen_at): ?Sensors
	{
		$result = $this->mapToFind(
			$this->getTableName(),
			$last_seen_at,
			'last_seen_at',
			$this->allowedColumns(),
		);
		if ($result === null) {
			return null;
		}
		/** @var array{id: int, value: float, recorded_at: string, sensor_id: int} $data */
		$data = (array) $result;
		return $this->hydrate($data);
	}

	public function findByLastSeenManual(?string $last_seen_manual): ?Sensors
	{
		$result = $this->mapToFind(
			$this->getTableName(),
			$last_seen_manual,
			'last_seen_manual',
			$this->allowedColumns(),
		);
		if ($result === null) {
			return null;
		}
		/** @var array{id: int, value: float, recorded_at: string, sensor_id: int} $data */
		$data = (array) $result;
		return $this->hydrate($data);
	}
	public function findByCreatedAt(string $created_at): ?Sensors
	{
		$result = $this->mapToFind(
			$this->getTableName(),
			$created_at,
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
	/** @return array<string,Sensors|string> */
	public function findWithDevice(int $id): ?array
	{
		$sql = "SELECT sensors.*, devices.name AS device_name
            FROM sensors
            JOIN devices ON sensors.device_id = devices.id
            WHERE sensors.id = :id LIMIT 1;";

		$rows = $this->database->query($sql, [':id' => $id]);

		if (empty($rows)) {
			return null;
		}

		return [
			'sensor' => $this->hydrate($rows[0]),
			'device_name' => $rows[0]['device_name'],
		];
	}

	public function save(Sensors $sensors): void
	{
		if ($sensors->getId() !== null) {
			$this->database->execute(
				'UPDATE ' .
					$this->getTableName() .
					' SET name = :name, unit = :unit, warning_threshold = :warning_threshold, critical_threshold = :critical_threshold, last_seen_at = :last_seen_at, last_seen_manual = :last_seen_manual, created_at = :created_at, device_id = :device_id WHERE id = :id;',
				[
					':id' => $sensors->getId(),
					':name' => $sensors->getName(),
					':unit' => $sensors->getUnit(),
					':warning_threshold' => $sensors->getWarningThreshhold(),
					':critical_threshold' => $sensors->getCriticalThreshhold(),
					':last_seen_at' => $sensors->getLastSeenAt(),
					':last_seen_manual' => $sensors->getLastSeenManual(),
					':created_at' => $sensors->getCreatedAt(),
					':device_id' => $sensors->getDeviceId(),
				],
			);
		} else {
			$this->database->execute(
				'INSERT INTO ' .
					$this->getTableName() .
					' (name, unit, warning_threshold, critical_threshold, last_seen_at, last_seen_manual, created_at, device_id) VALUES (:name, :unit, :warning_threshold, :critical_threshold, :last_seen_at, :last_seen_manual, :created_at, :device_id);',
				[
					':name' => $sensors->getName(),
					':unit' => $sensors->getUnit(),
					':warning_threshold' => $sensors->getWarningThreshhold(),
					':critical_threshold' => $sensors->getCriticalThreshhold(),
					':last_seen_at' => $sensors->getLastSeenAt(),
					':last_seen_manual' => $sensors->getLastSeenManual(),
					':created_at' => $sensors->getCreatedAt(),
					':device_id' => $sensors->getDeviceId(),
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
