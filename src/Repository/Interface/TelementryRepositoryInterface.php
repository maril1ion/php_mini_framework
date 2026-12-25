<?php
declare(strict_types=1);
namespace App\Repository\Interface;
use App\Entity\TelemetryLog;

interface TelementryRepositoryInterface
{
	public function findById(int $id): ?TelemetryLog;
	public function findByValue(?float $value): ?TelemetryLog;
	public function findByRecordedAt(string $recorded_at): ?TelemetryLog;
	/** @return array<string> */
	public function findAll(string $table): array;
	/** @return array<string, mixed> findWithSensors */
	public function findWithSensors(int $id): ?array;
	public function save(TelemetryLog $device): void;
 /** @param array<TelemetryLog> $telemetryLogs */
	public function saveBath(array $telemetryLogs): void;
	public function delete(int $int): void;
}
