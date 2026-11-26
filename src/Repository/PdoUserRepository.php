<?php
declare(strict_types=1);
namespace App\Repository;
use App\Repository\UserRepositoryInterface;
use App\Entity\User;
use App\Database\Database;

final class PdoUserRepository implements UserRepositoryInterface
{
	private Database $database;
	private User $user;
	public function __construct(Database $database, User $user)
	{
		$this->database = $database;
		$this->user = $user;
	}
	private function mapToFind(string $valueSQL, string|int $value): ?User
	{
		$row = $this->database->query(
			"SELECT * FROM users WHERE $valueSQL = :$valueSQL)",
			[
				":{$valueSQL}" => $value,
			],
		);
		if (empty($row)) {
			return null;
		}
		$userData = $row[0];
		return new User($userData['id'], $userData['name'], $userData['email']);
	}
	public function findById(int $id): ?User
	{
		return $this->mapToFind('id', $id);
	}

	public function findByName(string $name): ?User
	{
		return $this->mapToFind('name', $name);
	}
	public function findByEmail(string $email): ?User {
		return $this->mapToFind('email', $email);
	}
	public function findAll(): array {
		$row = $this->database->query(
				"SELECT * FROM users"
			);
			return $row;
	}
	public function save(User $user): void
	{
		$userId = $this->user->getId();
		$userName = $this->user-> getName();
		$userEmail = $this->user->getEmail();

		$id = $this->findById($userId);
		if ($id !== null){
		$this->database->execute(
			"UPDATE users SET id = :id WHERE name = :name and email = :email;",
			[
				':id' => $id,
				':name' => $userName,
				':email' => $userEmail,
			],
		);
		}else if($id === null) {
			$this->database->execute(
				"INSERT INTO users (name, email) VALUES (:name, :email);",
				[
					':name' => $userName,
					':email' => $userEmail,
				],
			);
		}
	}
	public function delete(int $id): void {}
}
