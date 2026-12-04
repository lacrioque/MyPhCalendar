<?php

class Database {

    private $hostname = 'localhost';
    private $username = 'calendar';
    private $password = 'calendar';
    private $database = 'calendar';

    private $connection;
    private static $instance = null;

    private function __construct() {
        $this->connect();
    }

    private function connect() {
        $this->connection = new mysqli($this->hostname, $this->username, $this->password, $this->database);
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->connection;
    }

}
