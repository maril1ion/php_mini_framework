<?php
declare(strict_types=1);
namespace App\Entity;

use JsonSerializable;

final class Alarm implements JsonSerializable
{
	public function __construct(
		private readonly ?int $id,
		private readonly int $sensor_id,
		private readonly string $type,
		private readonly ?int $telemetry_log_id,
		private readonly ?float $value,
		private readonly ?float $threshold,
		private readonly string $message,
		private readonly string $status,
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
	public function getValue(): ?float
	{
		return $this->value;
	}
	public function getThreshold(): ?float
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
    /** @var \DateTimeImmutable $date */
    $date = $this->created_at;
    return $date->format('Y-m-d H:i:s');
	}
	public function getResolvedAt(): ?string
	{
		return $this->resolved_at;
	}
 public function jsonSerialize(): array // 2. Добавьте этот метод
    {
        return [
            'id' => $this->id,
            'sensor_id' => $this->sensor_id,
            'type' => $this->type,
            'telemetry_log_id' => $this->telemetry_log_id,
            'value' => $this->value,
            'threshold' => $this->threshold,
            'message' => $this->message,
            'status' => $this->status,
            'acknowledged_by' => $this->acknowledged_by,
            'created_at' => $this->getCreatedAt(),
            'resolved_at' => $this->getResolvedAt(),
        ];
    }
}
