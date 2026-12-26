<?php
declare(strict_types=1);
namespace App\Repository;

use App\Database\Database;
abstract class AbstractRepository
{
	/**
	 * @var array<string>
	 */
	protected array $allowedColumns = [];
	protected Database $database;
	public function __construct(Database $database)
	{
		$this->database = $database;
	}
	/**
     * @param array<string> $allowedColumns
     * @return array<string>
     */
    public function setAllowedColumns(array $allowedColumns): array
    {
        return $this->allowedColumns = $allowedColumns;
    }

    /**
     * @return array<string>
     */
    public function getAllowedColumns(): array
    {
        return $this->allowedColumns;
    }
    /**
	 * @param array<string> $allowedColumns
	 * @return object|null
	 */
	public function mapToFind(
		string $table,
		mixed $value,
		string $column,
		array $allowedColumns,
	): ?object{
		if (!in_array($column, $allowedColumns, true)) {
			throw new \InvalidArgumentException("Invalid column name: $column");
		} else {
			$row = $this->database->query(
				"SELECT * FROM $table WHERE $column = :$column;",
				[
					":{$column}" => $value,
				],
			);
			if (empty($row)) {
				return null;
			}
			$userData = $row[0];
			return $this->hydrate($userData);
		}
	}
	/**
     * @param array<string> $allowedColumns
     * @return array<object>
     */
	public function mapToFindAll(
		string $table,
		mixed $value,
		string $column,
		array $allowedColumns,
	): array {
		if (!in_array($column, $allowedColumns, true)) {
			throw new \InvalidArgumentException("Invalid column name: $column");
		}

		$rows = $this->database->query(
			"SELECT * FROM {$table} WHERE {$column} = :{$column};",
			[":{$column}" => $value],
		);

		$results = [];
		foreach ($rows as $row) {
			$results[] = $this->hydrate($row);
		}

		return $results; // Возвращает массив объектов!
	}
	public function findByAll(string $table): array
	{
		$data = [];
		$row = $this->database->query('SELECT * FROM ' . $table);
		foreach ($row as $newUserObject) {
			$data[] = $this->hydrate($newUserObject);
		}
		return $data;
	}
	abstract protected function hydrate(array $data): object;
}
