<?php

require_once __DIR__ . '/Database.php';

class Appointment {
    public int $id;
    public string $title;
    public string $description;
    public DateTime $startDateTime;
    public DateTime $endDateTime;
    public int $calendarId;
    private $connection;

    public function __construct(int $id, string $title, string $description, DateTime $startDateTime, DateTime $endDateTime, int $calendarId) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->startDateTime = $startDateTime;
        $this->endDateTime = $endDateTime;
        $this->calendarId = $calendarId;
        $this->connection = Database::getInstance()->getConnection();
    }


    public function save(): void {
        $sql = "INSERT INTO appointments (title, description, startDateTime, endDateTime, calendarId) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([$this->title, $this->description, $this->startDateTime->format('Y-m-d H:i:s'), $this->endDateTime->format('Y-m-d H:i:s'), $this->calendarId]);
        $this->id = $this->connection->lastInsertId();
    }

    public function update(): void {
        $sql = "UPDATE appointments SET title = ?, description = ?, startDateTime = ?, endDateTime = ?, calendarId = ? WHERE id = ?";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([$this->title, $this->description, $this->startDateTime->format('Y-m-d H:i:s'), $this->endDateTime->format('Y-m-d H:i:s'), $this->id]);
    }

    public function delete(): void {
        $sql = "DELETE FROM appointments WHERE id = ?";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([$this->id]);
    }
}
