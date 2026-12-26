<?php
declare(strict_types=1);
namespace App\Repository\Interface;
use App\Entity\Device;

interface DeviceRepositoryInterface
{
	public function findById(int $id): ?Device;
	public function findByName(string $name): ?Device;
	public function findByLocation(string $location): ?Device;
	public function findByStatus(string $status): ?Device;
	public function findByOwner(string $owner): ?Device;
	public function findByTakenBy(?string $taken_by): ?Device;
	public function findCreatedAt(?string $createdAt): ?Device;
	/** @return array<string> */
	public function findAll(string $table): array;
	public function save(Device $device): void;
	public function delete(int $int): void;
}
