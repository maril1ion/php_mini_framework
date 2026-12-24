<?php
declare(strict_types=1);
namespace App\Database;
use PDO;
use PDOException;
final class Database
{
	private PDO $pdo;
	public function __construct(PDO $pdo)
	{
		$this->pdo = $pdo;
	}
	/**
	 * @param array<string, string|int> $params
	 * @return list<array<string, string>>
	 */
	public function query(string $sql, array $params = []): array
	{
		$pdo = $this->pdo;
		$stmt = $pdo->prepare($sql);
		$stmt->execute($params);

		/** @var list<array<string, string>> $rows */
		$rows = $stmt->fetchAll();
		return $rows;
	}
	/**
 * @param array<string, int|float|string|null>|list<mixed> $params
 */
	public function execute(string $sql, array $params = []): int
	{
		$pdo = $this->pdo;
		$sth = $pdo->prepare($sql);
		$sth->execute($params);
		return $sth->rowCount();
	}
}
