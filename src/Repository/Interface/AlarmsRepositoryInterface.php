<?php
declare(strict_types=1);
namespace App\Repository\Interface;
use App\Entity\Alarm;

interface AlarmsRepositoryInterface
{
	public function findById(int $id): ?Alarm;
	/** @return array{sensor: Alarm, sensors_name: string}|null*/
	public function findWithSensorId(int $sensor_id): ?array;
	public function findByType(string $type): ?Alarm;
	/** @return array{alarm: Alarm, telemetry_logs_name: string}|null*/
	public function findWithTelemetryLogId(?int $telemetry_log_id): ?array;
	public function findByValue(?int $value): ?Alarm;
	public function findByThreshold(?int $threshold): ?Alarm;
	public function findByMessage(string $message): ?Alarm;
	public function findByStatus(string $status): ?Alarm;
	public function findByAcknowledgedBy(?string $acknowledged_by): ?Alarm;
	public function findByCreatedAt(string $created_at): ?Alarm;
	public function findByResolvedAt(?string $resolved_at): ?Alarm;
	/** @return array<string> */
	public function findAll(string $table): array;
	public function save(Alarm $device): void;
	public function delete(int $int): void;
}
