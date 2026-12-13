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
		return 'telemtry_log';
	}
	/*
	 * @return array<string> allowedColumns
	 */
	private function allowedColumns(): array
	{
		return $this->getAllowedColumns([
			'id',
			'value',
			'recorder_at',
			'sensor_id',
		]);
	}
	protected function hydrate(array $data): 	TelemetryLog{
		$recorderAtString = $data['recorder_at'] ?? 'now';
		$recorderAt = new \DateTimeImmutable($recorderAtString);
		return new TelemetryLog(
			isset($data['id']) ? (int) $data['id'] : null,
			isset($data['value'])
				? (float) $data['value']
				: null,
			$recorderAt,
			(int) ($data['sensor_id'] ?? 0),
		);
	}
	public function findById(int $id): ?TelemetryLog
	{
		return $this->mapToFind(
			$this->getTableName(),
			$id,
			'id',
			$this->allowedColumns(),
		);
	}
	public function findByValue(?float $value): ?TelemetryLog	{
		return $this->mapToFind(
			$this->getTableName(),
			$value,
			'value',
			$this->allowedColumns(),
		);
	}

	public function findByRecorderAt(string $recorded_at): ?TelemetryLog
	{
		return $this->mapToFind(
			$this->getTableName(),
			$recorded_at,
			'created_at',
			$this->allowedColumns(),
		);
	}

	public function findAll(string $table): array
	{
		return $this->findByAll($table);
	}
	public function findWithSensors(int $id): ?array
	{
		$sql = "SELECT telemetry_log.*, sensors.name AS sensors_name
            FROM telemetry_log
            JOIN sensors ON telemetry_log.sensor_id = sensors.id
            WHERE telemetry_log.id = :id LIMIT 1;";

		$rows = $this->database->query($sql, [':id' => $id]);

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
					' SET value = :value, recorded_at = :recorded_at, sensor_id = :sensor_id, WHERE id = :id;',
				[
					':id' => $telemetry->getId(),
					':value' => $telemetry->getValue(),
					':recorded_at' => $telemetry->getRecorededAt(),
					':sensor_id' => $telemetry->get(),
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
