<?php

class Task {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        return $this->pdo->query("SELECT * FROM tasks ORDER BY id DESC")->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($title, $description, $status) {
        $stmt = $this->pdo->prepare("
            INSERT INTO tasks (title, description, status)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$title, $description, $status]);
        return $this->pdo->lastInsertId();
    }

    public function update($id, $title, $description, $status) {
        $stmt = $this->pdo->prepare("
            UPDATE tasks
            SET title = ?, description = ?, status = ?
            WHERE id = ?
        ");
        return $stmt->execute([$title, $description, $status, $id]);
    }

    public function delete($id) {
        return $this->pdo->prepare("DELETE FROM tasks WHERE id = ?")
            ->execute([$id]);
    }
}