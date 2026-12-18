<?php
declare(strict_types=1);
namespace App\Entity;
final class Alarm
{
	public function __construct(
		private readonly ?int $id,
		private readonly int $sensor_id,
		private readonly string $type,
		private readonly ?int $telemetry_log_id,
		private readonly ?int $value,
		private readonly ?int $threshold,
		private readonly string $message,
		private readonly string $status = 'active',
		private readonly ?string $acknowledged_by,
		private readonly \DateTimeImmutable $created_at,
		private readonly ?string $resolved_at,
	) {}
	public function getId(): ?int
	{
		return $this->id;
	}
	public function getSensorId(): int
	{
		return $this->sensor_id;
	}
	public function getType(): string
	{
		return $this->type;
	}
	public function getTelemetryLogId(): ?int
	{
		return $this->telemetry_log_id;
	}
	public function getValue(): ?int
	{
		return $this->value;
	}
	public function getThreshold(): ?int
	{
		return $this->threshold;
	}
	public function getMessage(): string
	{
		return $this->message;
	}
	public function getStatus(): string
	{
		return $this->status;
	}
	public function getAcknowledgedBy(): ?string
	{
		return $this->acknowledged_by;
	}
	public function getCreatedAt(): string
	{
		return $this->created_at;
	}
	public function getResolvedAt(): ?string
	{
		return $this->resolved_at;
	}
}
