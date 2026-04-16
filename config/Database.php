<?php
namespace Config;

class Database {
    private $connection;

    public function __construct() {
        try {
            $this->connection = new \PDO(
                "mysql:host=localhost;port=3306;dbname=phppdobd",
                "root",
                ""
            );

            $this->connection->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            $this->connection->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);

        } catch (\PDOException $e) {
            die("Error: " . $e->getMessage());
        }
    }

    public function getConnection() {
        return $this->connection;
    }
}
?>