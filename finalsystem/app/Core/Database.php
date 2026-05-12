<?php

class Database
{
    private static ?Database $instance = null;

    private Mysqli $connection;

    // Private Constructor 
    private function __construct()
    {
        // Load database configuration
        $config = require __DIR__ . '/../Config/Database.php';

        // Create connection
        $this->connection = new Mysqli(
            $config['hpst'],
            $config['username'],
            $config['password'],
            $config['database'],
            $config['port'] ?? 3306
        );

        // check connection
        if ($this->connection->connect_error) {
            die('Database connection failed: ' . $this->connection->connect_error);
        }

        // Set charset
        $this->connection->set_charset('utf8mb4');
    }

    /**
     * Get the single Database instance
     * @return mysqli
     */

    public static function getConnection(): Mysqli
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance->connection;
    }

    // Prevent cloning and unserialization
    private function __clone() {}

    // prevent unserialization
    private function __wakeup()
    {
        throw new \Exception("Cannot unserialize singleton");
    }
}