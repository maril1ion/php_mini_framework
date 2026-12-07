<?php
declare(strict_types=1);
namespace App\Repository;

use App\Database\Database;
abstract class AbstractRepository
{
	private array $allowedColumns;
	protected Database $database;
	public function __construct(Database $database)
	{
		$this->database = $database;
	}
	public function getAllowedColumns(array $allowedColumns): array
	{
		return $this->allowedColumns = $allowedColumns;
	}
	public function mapToFind(
	string $table,
		mixed $value,
		string $valueSQL,
		array $allowedColumns,
	): ?object {
		if (!in_array($valueSQL, $allowedColumns, true)) {
			throw new \InvalidArgumentException("Invalid column name: $valueSQL");
		} else {
			$row = $this->database->query(
				"SELECT * FROM $table WHERE $valueSQL = :$valueSQL;",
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
	public function findAll(): array
	{
		$data = [];
		$row = $this->database->query('SELECT * FROM users');
		foreach ($row as $newUserObject) {

			$data[] = $this->hydrate($newUserObject);

		}
		return $data;
	}
	abstract protected function hydrate(array $data): object;
}
