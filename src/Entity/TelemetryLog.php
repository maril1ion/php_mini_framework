<?php
declare(strict_types=1);
namespace App\Entity;

use JsonSerializable;

class TelemetryLog implements JsonSerializable
{
	public function __construct(
		private readonly ?int $id,
		private readonly ?float $value,
		private readonly \DateTimeImmutable $recorded_at,
		private readonly int $sensor_id,
	) {}

	public function getId(): ?int
	{
		return $this->id;
	}

	public function getValue(): ?float
	{
		return $this->value;
	}
	public function getRecorededAt(): string
	{

		return $this->recorded_at->format('Y-m-d H:i:s');

	}
	public function getSensorId(): int
	{
		return $this->sensor_id;
	}
	public function jsonSerialize(): array
	{
		return [
			'id' => $this->id,
			'value' => $this->value,
			'recorded_at' => $this->recorded_at->format('Y-m-d H:i:s'),
			'sensor_id' => $this->sensor_id,
		];
	}
}
