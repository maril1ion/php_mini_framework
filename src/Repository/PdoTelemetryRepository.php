<?php

declare(strict_types=1);

namespace App\Repository;

use App\Repository\Interface\TelementryRepositoryInterface;
use App\Entity\TelemetryLog;

final class PdoTelemetryRepository extends AbstractRepository implements
	TelementryRepositoryInterface
{
	private function getTableName(): string
	{
		return 'telemetry_logs';
	}
	/**
	 * @return array<string> allowedColumns
	 */
	private function allowedColumns(): array
	{
		return $this->getAllowedColumns([
			'id',
			'value',
			'recorded_at',
			'sensor_id',
		]);
	}
	/**
	 * @param array{id?: int|string, value?: float|int|string, recorded_at?: string, sensor_id?: int|string} $data
	 * @return TelemetryLog
	 */
	protected function hydrate(array $data): TelemetryLog
	{
		$recordedAtString = $data['recorded_at'] ?? 'now';
		$recordedAt = new \DateTimeImmutable($recordedAtString);
		return new TelemetryLog(
			isset($data['id']) ? (int) $data['id'] : null,
			isset($data['value']) ? (float) $data['value'] : null,
			$recordedAt,
			(int) ($data['sensor_id'] ?? 0),
		);
	}

	public function findById(int $id): ?TelemetryLog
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
	public function findByValue(?float $value): ?TelemetryLog
	{
		$result = $this->mapToFind(
			$this->getTableName(),
			$value,
			'value',
			$this->allowedColumns(),
		);
		if ($result === null) {
			return null;
		}
		/** @var array{id: int, value: float, recorded_at: string, sensor_id: int} $data */
		$data = (array) $result;
		return $this->hydrate($data);
	}

	public function findByRecordedAt(string $recorded_at): ?TelemetryLog
	{
		$result = $this->mapToFind(
			$this->getTableName(),
			$recorded_at,
			'recorded_at',
			$this->allowedColumns(),
		);
		if ($result === null) {
			return null;
		}
		/** @var array{id: int, value: float, recorded_at: string, sensor_id: int} $data */
		$data = (array) $result;
		return $this->hydrate($data);
	}
	/** @return array<string, mixed> findAll */
	public function findAll(string $table): array
	{
		return $this->findByAll($table);
	}
	/** @return array<string, mixed> findWithSensors */
	public function findWithSensors(int $id): ?array
	{
		$sql = "SELECT telemetry_logs.*, sensors.name AS sensors_name
            FROM telemetry_logs
            JOIN sensors ON telemetry_logs.sensor_id = sensors.id
            WHERE telemetry_logs.sensor_id = :sensor_id;";

		$rows = $this->database->query($sql, [':sensor_id' => $id]);

		if (empty($rows)) {
			return null;
		}

		return [
			'sensor' => $this->hydrate($rows[0]),
			'sensors_name' => $rows[0]['sensors_name'],
		];
	}

	public function save(TelemetryLog $telemetry): void
	{
		if ($telemetry->getId() !== null) {
			$this->database->execute(
				'UPDATE ' .
					$this->getTableName() .
					' SET value = :value, recorded_at = :recorded_at, sensor_id = :sensor_id WHERE id = :id;',
				[
					':id' => $telemetry->getId(),
					':value' => $telemetry->getValue(),
					':recorded_at' => $telemetry->getRecorededAt(),
					':sensor_id' => $telemetry->getSensorId(),
				],
			);
		} else {
			$this->database->execute(
				'INSERT INTO ' .
					$this->getTableName() .
					' (value, recorded_at, sensor_id) VALUES (:value, :recorded_at, :sensor_id);',
				[
					':value' => $telemetry->getValue(),
					':recorded_at' => $telemetry->getRecorededAt(),
					':sensor_id' => $telemetry->getSensorId(),
				],
			);
		}
	}
	/**
	 * @param array<TelemetryLog> $telemetryLog
	 */
	public function saveBath(array $telemetryLog): void
	{
		if (empty($telemetryLog)) {
			return;
		}
		$sqlParts = [];
		$params = [];

		foreach ($telemetryLog as $log) {
			$sqlParts[] = '(?,?,?)';
			$params[] = $log->getValue();
			$params[] = $log->getRecorededAt();
			$params[] = $log->getSensorId();
		}
		$sql =
			'INSERT INTO ' .
			$this->getTableName() .
			' (value, recorded_at, sensor_id) VALUES ' .
			implode(', ', $sqlParts) .
			';';
		$this->database->execute($sql, $params);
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
