<?php
declare(strict_types=1);
namespace App\Repository\Interface;

use App\Entity\Device;
use App\Entity\Sensors;

interface SensorsRepositoryInterface
{

	public function findById(int $id): ?Sensors;
	public function findByName(string $name): ?Sensors;
	public function findAllByName(string $name): array;
	public function findByUnit(string $unit): ?Sensors;
	public function findByWarning(?float $warning_threshhold): ?Sensors;
	public function findByCritical(?float $critical_threshhold): ?Sensors;
	public function findByLastSeenAt(?string $last_seen_at): ?Sensors;
	public function findByLastSeenManual(?string $last_seen_manual): ?Sensors;
	public function findByCreatedAt(string $created_at): ?Sensors;
	public function findAll(string $table): array;
public function findWithDevice(int $id): ?array;
	public function save(Sensors $sensors): void;
	public function delete(int $id): void;

}
