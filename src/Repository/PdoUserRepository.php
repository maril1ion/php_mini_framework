<?php
declare(strict_types=1);
namespace App\Repository;
use App\Repository\UserRepositoryInterface;
use App\Entity\User;
use App\Database\Database;

final class PdoUserRepository implements UserRepositoryInterface{
	private Database $database;
	private User $user;
	public function __construct(Database $database, User $user)
 {
 	$this -> database = $database;
  $this -> user = $user;
 }

	public function findById(int $id): ?User
	{
		$databse = $this-> database;
		$user = $this -> user;
		$this->database->query("SELECT id FROM users WHERE id = :id)", [
			':id' => $id
		]);
	}

	public function findByName(string $name): ?User
	{}
	public function findByEmail(string $email): ?User
	{}
	public function findAll(): array
	{}
	public function save(User $user): void
	{}
	public function delete(int $id): void
	{}

}
