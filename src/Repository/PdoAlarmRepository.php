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
	/**
	 * @return array<string>
	 */
	private function allowedColumns(): array
	{
		return $this->getAllowedColumns([
			'id',
			'sensor_id',
			'type',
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
	/**
	 * @param array<string, mixed> $data
	 * @return Alarm
	 */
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
			isset($data['acknowledged_by'])
				? (string) $data['acknowledged_by']
				: null,
			$createdAt,
			isset($data['resolved_at']) ? (string) $data['resolved_at'] : null,
		);
	}
	public function findById(int $id): ?Alarm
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
	/**
	 * @return array{sensor: Alarm, sensors_name: string}|null
	 */
	public function findWithSensorId(int $sensor_id): ?array
	{
		$sql = "SELECT alarms.*, sensors.name AS sensors_name
            FROM alarms
            JOIN sensors ON alarms.sensors_id = sensors.id
            WHERE alarms.sensor_id = :sensor_id;";

		$rows = $this->database->query($sql, [':sensor_id' => $sensor_id]);

		if (empty($rows)) {
			return null;
		}

		/** @var array<string, mixed> $firstRow */
		$firstRow = $rows[0];
		return [
			'sensor' => $this->hydrate($firstRow),
			'sensors_name' => (string) ($firstRow['sensors_name'] ?? ''),
		];
	}

	public function findByType(string $type): ?Alarm
	{
		$result = $this->mapToFind(
			$this->getTableName(),
			$type,
			'type',
			$this->allowedColumns(),
		);
		if ($result === null) {
			return null;
		}
		/** @var array{id: int, value: float, recorded_at: string, sensor_id: int} $data */
		$data = (array) $result;
		return $this->hydrate($data);
	}
	public function findByValue(?int $value): ?Alarm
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

	public function findByThreshold(?int $threshold): ?Alarm
	{
		$result = $this->mapToFind(
			$this->getTableName(),
			$threshold,
			'threshold',
			$this->allowedColumns(),
		);
		if ($result === null) {
			return null;
		}
		/** @var array{id: int, value: float, recorded_at: string, sensor_id: int} $data */
		$data = (array) $result;
		return $this->hydrate($data);
	}

	public function findByMessage(string $message): ?Alarm
	{
		$result = $this->mapToFind(
			$this->getTableName(),
			$message,
			'message',
			$this->allowedColumns(),
		);
		if ($result === null) {
			return null;
		}
		/** @var array{id: int, value: float, recorded_at: string, sensor_id: int} $data */
		$data = (array) $result;
		return $this->hydrate($data);
	}

	public function findByStatus(string $status): ?Alarm
	{
		$result = $this->mapToFind(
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
	public function findByAcknowledgedBy(?string $acknowledged_by): ?Alarm
	{
		$result = $this->mapToFind(
			$this->getTableName(),
			$acknowledged_by,
			'acknowledged_by',
			$this->allowedColumns(),
		);
		if ($result === null) {
			return null;
		}
		/** @var array{id: int, value: float, recorded_at: string, sensor_id: int} $data */
		$data = (array) $result;
		return $this->hydrate($data);
	}

	public function findByCreatedAt(string $created_at): ?Alarm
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

	public function findByResolvedAt(?string $resolved_at): ?Alarm
	{
		$result = $this->mapToFind(
			$this->getTableName(),
			$resolved_at,
			'resolved_at',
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
	 * @return array{alarm: Alarm, telemetry_logs_name: string}|null
	 */
	public function findWithTelemetryLogId(?int $telemetry_log_id): ?array
	{
		$sql = "SELECT alarms.*, telemetry_logs.name AS telemetry_logs_name
            FROM alarms
            JOIN telemetry_logs ON alarms.telemetry_logs_id = telemetry_logs.id
            WHERE alarms.telemetry_logs_id = :telemetry_logs;";

		$rows = $this->database->query($sql, [
			':telemetry_logs' => $telemetry_log_id,
		]);

		if (empty($rows)) {
			return null;
		}
		/** @var array<string, mixed> $firstRow */
		$firstRow = $rows[0];

		return [
				'alarm' => $this->hydrate($firstRow),
				'telemetry_logs_name' => (string) ($firstRow['telemetry_logs_name'] ?? ''),
			];
	}
	/** @return array<string> */
	public function findAll(string $table): array
	{
		return $this->findByAll($table);
	}

	public function save(Alarm $alarms): void
	{
		if ($alarms->getId() !== null) {
			$this->database->execute(
				'UPDATE ' .
					$this->getTableName() .
					' SET sensor_id = :sensor_id, type = :type, telemetry_log_id = :telemetry_log_id, value = :value, threshold = :threshold, message = :message, status = :status, acknowledged_by = :acknowledged_by, created_at = :created_at, resolved_at = :resolved_at WHERE id = :id;',

				[
					':id' => $alarms->getId(),
					':sensor_id' => $alarms->getSensorId(),
					':type' => $alarms->getType(),
					':telemetry_log_id' => $alarms->getTelemetryLogId(),
					':value' => $alarms->getValue(),
					':threshold' => $alarms->getThreshold(),
					':message' => $alarms->getMessage(),
					':status' => $alarms->getStatus(),
					':acknowledged_by' => $alarms->getAcknowledgedBy(),
					':created_at' => $alarms->getCreatedAt(),
					':resolved_at' => $alarms->getResolvedAt(),
				],
			);
		} else {
			$this->database->execute(
				'INSERT INTO ' .
					$this->getTableName() .
					' (sensor_id, type, telemetry_log_id, value, threshold, message, status, acknowledged_by, created_at, resolved_at) VALUES (:sensor_id,:type, :telemetry_log_id, :value,:threshold,:message,:status, :acknowledged_by,:created_at,:resolved_at);',
				[
					':sensor_id' => $alarms->getSensorId(),
					':type' => $alarms->getType(),
					':telemetry_log_id' => $alarms->getTelemetryLogId(),
					':value' => $alarms->getValue(),
					':threshold' => $alarms->getThreshold(),
					':message' => $alarms->getMessage(),
					':status' => $alarms->getStatus(),
					':acknowledged_by' => $alarms->getAcknowledgedBy(),
					':created_at' => $alarms->getCreatedAt(),
					':resolved_at' => $alarms->getResolvedAt(),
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
