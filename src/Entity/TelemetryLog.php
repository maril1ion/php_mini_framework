<?php
declare(strict_types=1);
namespace App\Entity;

class TelemetryLog
{
	public function __construct(
	private readonly ?int $id,
	private readonly ?float $value,
	private readonly string $recorded_at,
	private readonly int $sensor_id,
	)
	{
	}

	public function getId (): ?int
	{
		 return $this->id;
	}

	public function getValue (): ?float
	{
		 return $this->value;
	}
	public function getRecorededAt (): string
	{
		 return $this->recorded_at;
	}
	public function getSensorId (): int
	{
		 return $this->sensor_id;
	}
}
