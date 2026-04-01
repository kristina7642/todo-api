<?php

require_once 'Task.php';

class TaskController {
    private $task;

    public function __construct($pdo) {
        $this->task = new Task($pdo);
    }

    public function getAll() {
        $this->json($this->task->getAll());
    }

    public function getOne($id) {
        $task = $this->task->getById($id);

        if (!$task) {
            return $this->error("Task not found", 404);
        }

        $this->json($task);
    }

    public function create() {
        $data = $this->input();

        $data = $this->sanitize($data);

        $errors = $this->validate($data, true);
        if (!empty($errors)) {
            return $this->error($errors, 422);
        }

        $id = $this->task->create(
            $data['title'],
            $data['description'] ?? null,
            $data['status'] ?? 'pending'
        );

        $this->json($this->task->getById($id), 201);
    }

    public function update($id) {
        $task = $this->task->getById($id);

        if (!$task) {
            return $this->error("Task not found", 404);
        }

        $data = $this->input();
        $data = $this->sanitize($data);

        $errors = $this->validate($data, false);
        if (!empty($errors)) {
            return $this->error($errors, 422);
        }

        $this->task->update(
            $id,
            $data['title'] ?? $task['title'],
            $data['description'] ?? $task['description'],
            $data['status'] ?? $task['status']
        );

        $this->json($this->task->getById($id));
    }

    public function delete($id) {
        $task = $this->task->getById($id);

        if (!$task) {
            return $this->error("Task not found", 404);
        }

        $this->task->delete($id);

        $this->json(["message" => "Task deleted"]);
    }

    private function input() {
        return json_decode(file_get_contents("php://input"), true) ?? [];
    }

    private function sanitize($data) {
        return array_map(function($value) {
            return is_string($value)
                ? trim(htmlspecialchars($value, ENT_QUOTES, 'UTF-8'))
                : $value;
        }, $data);
    }

    private function validate($data, $isCreate = true) {
        $errors = [];

        if ($isCreate || isset($data['title'])) {
            if (!isset($data['title']) || $data['title'] === '') {
                $errors['title'] = 'Title обязателен';
            } elseif (mb_strlen($data['title']) < 3) {
                $errors['title'] = 'Title минимум 3 символа';
            } elseif (mb_strlen($data['title']) > 255) {
                $errors['title'] = 'Title максимум 255 символов';
            }
        }

        if (isset($data['description'])) {
            if (mb_strlen($data['description']) > 1000) {
                $errors['description'] = 'Description максимум 1000 символов';
            }
        }

        if (isset($data['status'])) {
            $allowed = ['pending', 'in_progress', 'completed'];

            if (!in_array($data['status'], $allowed)) {
                $errors['status'] = 'Недопустимый статус';
            }
        }

        return $errors;
    }

    private function json($data, $code = 200) {
        http_response_code($code);
        header("Content-Type: application/json; charset=utf-8");
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function error($message, $code = 400) {
        $this->json(
            is_array($message) ? ["errors" => $message] : ["error" => $message],
            $code
        );
    }
}