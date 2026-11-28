<?php
declare(strict_types=1);
namespace App\Entity;

use PDO;

class DatabaseInitilization
{
	public function __construct(private PDO $pdo) {}
	public function init(): void
	{
		$this->pdo->exec('
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT NOT NULL
            );
        ');
	}
}
