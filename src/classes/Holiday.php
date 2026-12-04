<?php

require_once __DIR__ . '/Database.php';

class Holiday {
    public int $id;
    public string $name;
    public string $county;
    public DateTime $date;
    public int $calendarId;
    private $connection;

    public function __construct(int $id, string $name, string $county, DateTime $date, int $calendarId) {
        $this->id = $id;
        $this->name = $name;
        $this->county = $county;
        $this->date = $date;
        $this->calendarId = $calendarId;
        $this->connection = Database::getInstance()->getConnection();
    }

    public function save(): void {
        $sql = "INSERT INTO holidays (name, county, date, calendarId) VALUES (?, ?, ?, ?)";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([$this->name, $this->county, $this->date->format('Y-m-d'), $this->calendarId]);
        $this->id = $this->connection->lastInsertId();
    }

    public function update(): void {
        $sql = "UPDATE holidays SET name = ?, county = ?, date = ?, calendarId = ? WHERE id = ?";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([$this->name, $this->county, $this->date->format('Y-m-d'), $this->calendarId, $this->id]);
    }
}
