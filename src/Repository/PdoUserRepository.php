<?php
declare(strict_types=1);
namespace App\Repository;
use App\Repository\Interface\UserRepositoryInterface;
use App\Entity\User;
use App\Repository\AbstractRepository;
final class PdoUserRepository extends AbstractRepository implements UserRepositoryInterface
{
	private function allowedColumns(): array
	{
		return $this->getAllowedColumns(['id', 'name', 'email']);
	}
	public function findById(int $id): ?User
	{
		return $this->mapToFind('users', $id, 'id', $this->allowedColumns());
	}

	public function findByName(string $name): ?User
	{
			return $this->mapToFind('users', $name, 'name', ['id', 'name', 'email']);
	}
	public function findByEmail(string $email): ?User
	{
		return $this->mapToFind('users', $email, 'email', $this->allowedColumns());
	}
	/**
 *
 * @param array<string,string> $data
 */
	protected function hydrate(array $data): User
	{
			return new User((int) $data['id'], $data['name'], $data['email']);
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
