<?php
declare(strict_types=1);
namespace App\Entity;
final class Sensors
{
	public function __construct(
		private readonly ?int $id,
		private readonly string $name,
		private readonly string $unit,
		private readonly ?float $warning_threshold,
		private readonly ?float $critical_threshold,
		private readonly ?string $last_seen_at,
		private readonly ?string $last_seen_manual,
		private readonly \DateTimeImmutable $created_at,
		private readonly int $device_id,
	)
	{
	}

	public function getId (): ?int
	{
		return $this -> id;
	}

	public function getName (): string
	{
		return $this -> name;
	}
	public function getUnit (): string
	{
		return $this -> unit;
	}
	public function getWarningThreshhold (): ?float
	{
		return $this -> warning_threshold;
	}
	public function getCriticalThreshhold (): ?float
	{
		return $this -> critical_threshold;
	}
	public function getLastSeenAt (): ?string
	{
		return $this -> last_seen_at;
	}
	public function getLastSeenManual (): ?string
	{
		return $this -> last_seen_manual;
	}
	public function getCreatedAt (): string
	{
		return $this->created_at->format('Y-m-d H:i:s');
	}
	public function getDeviceId (): int
	{
		return $this -> device_id;
	}
}
