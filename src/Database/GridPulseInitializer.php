<?php
declare(strict_types=1);
namespace App\Database;

use PDO;

final class GridPulseInitializer
{
	public function __construct(private PDO $pdo) {}
	public function init(): void
	{
		$this->pdo->exec("
            CREATE TABLE IF NOT EXISTS devices (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                location TEXT NOT NULL,
                status TEXT NOT NULL DEFAULT 'active',
                owner TEXT NOT NULL,
                taken_by TEXT NULL,
                created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
                UNIQUE (name, location)
            );
        ");

		$this->pdo->exec("
			CREATE TABLE IF NOT EXISTS sensors (
			id INTEGER PRIMARY KEY AUTOINCREMENT,
			name TEXT NOT NULL,
			unit TEXT NOT NULL,
			warning_threshold REAL NULL,
			critical_threshold REAL NULL,
			last_seen_at TEXT NULL,
			last_seen_manual TEXT NULL,
			created_at TEXT DEFAULT CURRENT_TIMESTAMP,
			device_id INTEGER NOT NULL,
			UNIQUE (device_id, name),
			FOREIGN KEY (device_id) REFERENCES devices(id) ON DELETE RESTRICT
			);
		");

		$this->pdo->exec("
    			CREATE TABLE IF NOT EXISTS telemetry_logs (
       			id INTEGER PRIMARY KEY AUTOINCREMENT,
           	value REAL NOT NULL,
           	recorded_at TEXT NOT NULL,
           	sensor_id INTEGER NOT NULL,
            FOREIGN KEY (sensor_id) REFERENCES sensors(id) ON DELETE RESTRICT
       );
    ");

		$this->pdo->exec("
         CREATE INDEX IF NOT EXISTS idx_telemetry_sensor_time ON telemetry_logs(sensor_id, recorded_at);
      ");

		$this->pdo->exec("
    			CREATE TABLE IF NOT EXISTS alarms (
					    id INTEGER PRIMARY KEY AUTOINCREMENT,
					    sensor_id INTEGER NOT NULL,
							type TEXT NOT NULL,
							telemetry_log_id INTEGER NULL,
							value REAL NULL,
							threshold REAL NULL,
							message TEXT NULL,
							status TEXT DEFAULT 'active',
							acknowledged_by TEXT NULL,
							created_at TEXT DEFAULT CURRENT_TIMESTAMP,
							resolved_at TEXT NULL,
							FOREIGN KEY (sensor_id) REFERENCES sensors(id) ON DELETE RESTRICT,
						  FOREIGN KEY (telemetry_log_id) REFERENCES telemetry_logs(id) ON DELETE SET NULL
    );
    ");
	}
}
