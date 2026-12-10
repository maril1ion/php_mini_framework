<?php

declare(strict_types=1);

namespace App\Entity;

final class Device implements \JsonSerializable
{
	public function __construct(
		private readonly ?int $id,
		private readonly string $name,
		private readonly string $location,
		private readonly string $status = 'active',
		private readonly string $owner,
		private readonly ?string $taken_by,
		private readonly \DateTimeImmutable $created_at

	) {}
	public function getId(): ?int
	{
		return $this->id;
	}
	public function getName(): string
	{
		return $this->name;
	}
	public function getLocation(): string
	{
		return $this->location;
	}

	public function getStatus(): string
	{
		return $this->status;
	}

	public function getOwner(): string
	{
		return $this->owner;
	}
	public function getTakenBy(): ?string
	{
		return $this->taken_by;
	}
	public function getCreatedAt()
	{
		return $this->created_at->format('Y-m-d H:i:s');
	}

	public function jsonSerialize(): array
	{
		return [
			'id'         => $this->id,
			'name'       => $this->name,
			'location'   => $this->location,
			'status'     => $this->status,
			'owner'      => $this->owner,
			'taken_by'   => $this->taken_by,
			'created_at' => $this->getCreatedAt(),
		];
	}
}
