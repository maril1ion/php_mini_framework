<?php
declare(strict_types=1);
namespace App\Repository;
use App\Repository\UserRepositoryInterface;
use App\Entity\User;
use App\Database\Database;

final class PdoUserRepository implements UserRepositoryInterface
{
	private Database $database;
	public function __construct(Database $database)
	{
		$this->database = $database;
	}
	private function mapToFind(string $valueSQL, string|int $value): ?User
	{
		$allowedColumns = ['id', 'name', 'email'];
		if (!in_array($valueSQL, $allowedColumns, true)) {
    throw new \InvalidArgumentException("Invalid column name: $valueSQL");
		}else{
		$row = $this->database->query(
			"SELECT * FROM users WHERE $valueSQL = :$valueSQL;",
			[
				":{$valueSQL}" => $value,
			],
		);
		if (empty($row)) {
			return null;
		}
		$userData = $row[0];
		return $this->hydrate($userData);
		}
	}
	public function findById(int $id): ?User
	{
		return $this->mapToFind('id', $id);
	}

	public function findByName(string $name): ?User
	{
		return $this->mapToFind('name', $name);
	}
	public function findByEmail(string $email): ?User
	{
		return $this->mapToFind('email', $email);
	}
	/**
 *
 * @param array<string,string> $data
 */
	private function hydrate(array $data): User
	{
		return new User((int) $data['id'], $data['name'], $data['email']);
	}
	public function findAll(): array
	{
		$users = [];
		$row = $this->database->query('SELECT * FROM users');
		foreach ($row as $newUserObject) {

			$users[] = $this->hydrate($newUserObject);

		}
		return $users;
	}
	public function save(User $user): void
	{
		$userId = $user->getId();
		$userName = $user->getName();
		$userEmail = $user->getEmail();

		if ($userId !== null) {
			$this->database->execute(
				'UPDATE users SET name = :name, email = :email WHERE id = :id;',
				[
					':id' => $userId,
					':name' => $userName,
					':email' => $userEmail,
				],
			);
		} else {
			$this->database->execute(
				'INSERT INTO users (name, email) VALUES (:name, :email);',
				[
					':name' => $userName,
					':email' => $userEmail,
				],
			);
		}
	}
	public function delete(int $id): void
	{
		$this->database->execute('DELETE FROM users WHERE id = :id;', [
			':id' => $id,
		]);
	}
}
