<?php
declare(strict_types=1);
namespace App\Repository\Interface;
use App\Entity\TelemetryLog;

interface TelementryRepositoryInterface
{
	public function findById(int $id): ?TelemetryLog;
	public function findByValue(?float $value): ?TelemetryLog;
	public function findByRecorderAt(string $recorded_at): ?TelemetryLog;
	public function findBySensorId(int $sensor_id): ?TelemetryLog;
	public function findAll(string $table): array;
	public function findWithSensors(int $id): ?array;
	public function save(TelemetryLog $device): void;
	public function delete(int $int): void;
}
