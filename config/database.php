<?php
/**
 * Database Configuration
 * Handles MySQL connection via PDO
 */

class Database {
    private $host = "127.0.0.1";
    private $port = "3306";
    private $db_name = "eths_db";
    private $username = "root";
    private $password = "";
    private $conn;
    private static $instance = null;

    /**
     * Get singleton database connection (reuses connection per request)
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance->getConnection();
    }

    public function getConnection() {
        if ($this->conn !== null) {
            return $this->conn;
        }

        // Every DAL does `new Database()`. Share one PDO for the whole request.
        if (self::$instance !== null && self::$instance->conn !== null) {
            $this->conn = self::$instance->conn;
            $this->port = self::$instance->port;
            return $this->conn;
        }

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];
        if (defined('PDO::MYSQL_ATTR_CONNECT_TIMEOUT')) {
            $options[PDO::MYSQL_ATTR_CONNECT_TIMEOUT] = 1;
        }

        foreach ($this->candidatePorts() as $port) {
            if (!$this->portAcceptsConnections($port)) {
                continue;
            }

            try {
                $this->conn = $this->connect($port, $options);
                $this->port = $port;
                $this->rememberPort($port);
                self::$instance = $this;
                return $this->conn;
            } catch (PDOException $exception) {
                $msg = $exception->getMessage();

                if (
                    stripos($msg, 'Unknown database') !== false
                    || stripos($msg, 'SQLSTATE[HY000] [1049]') !== false
                ) {
                    try {
                        $dsnNoDb = "mysql:host={$this->host};port={$port};charset=utf8mb4";
                        $tmp = new PDO($dsnNoDb, $this->username, $this->password, $options);
                        $tmp->exec("CREATE DATABASE IF NOT EXISTS `{$this->db_name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                        $tmp = null;

                        $this->conn = $this->connect($port, $options);
                        $this->port = $port;
                        $this->rememberPort($port);
                        self::$instance = $this;
                        return $this->conn;
                    } catch (PDOException $e2) {
                        error_log("Connection error (db create failed): " . $e2->getMessage());
                        $this->conn = null;
                        continue;
                    }
                }

                error_log("Connection error: " . $msg);
                $this->conn = null;
            }
        }

        return null;
    }

    /**
     * Cached working port first, then XAMPP's 3306, then 3307.
     * A closed port is skipped before PDO so a dead port cannot stall the page.
     *
     * @return string[]
     */
    private function candidatePorts(): array {
        $cached = $this->readCachedPort();
        return array_values(array_unique(array_filter([
            $cached,
            '3306',
            '3307',
            (string)$this->port,
        ])));
    }

    private function connect(string $port, array $options): PDO {
        $dsn = "mysql:host={$this->host};port={$port};dbname={$this->db_name};charset=utf8mb4";
        return new PDO($dsn, $this->username, $this->password, $options);
    }

    private function portAcceptsConnections(string $port): bool {
        // Some hosts disable fsockopen. Skip the probe and let PDO connect.
        if (!function_exists('fsockopen')) {
            return true;
        }
        $errno = 0;
        $errstr = '';
        $socket = @fsockopen($this->host, (int)$port, $errno, $errstr, 0.2);
        if ($socket === false) {
            return false;
        }
        fclose($socket);
        return true;
    }

    private function portCachePath(): string {
        return sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'eths_lk_mysql_port.txt';
    }

    private function readCachedPort(): ?string {
        $path = $this->portCachePath();
        if (!is_file($path)) {
            return null;
        }
        $port = trim((string)@file_get_contents($path));
        return preg_match('/^\d+$/', $port) ? $port : null;
    }

    private function rememberPort(string $port): void {
        @file_put_contents($this->portCachePath(), $port, LOCK_EX);
    }
}
