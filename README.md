# To-Do List REST API (PHP)

REST API для управления задачами (To-Do List), разработанный на чистом PHP с использованием MySQL и PDO

## Описание проекта

API позволяет выполнять CRUD-операции с задачами:
- создание задачи
- получение списка задач
- получение одной задачи по ID
- обновление задачи
- удаление задачи

Проект реализован без использования фреймворков

## Технологии

- PHP (чистый PHP)
- MySQL
- PDO
- REST API
- Apache (.htaccess)
- JSON

## Структура проекта

todo-api/
├── db.php              # подключение к базе данных
├── Task.php            # модель задач
├── TaskController.php  # контроллер API
├── index.php           # роутер запросов
└── .htaccess           # настройка ЧПУ

## База данных

CREATE DATABASE IF NOT EXISTS todo_api;
USE todo_api;

CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    status ENUM('pending', 'in_progress', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

## Подключение к базе данных

$host = 'localhost';
$dbname = 'todo_api';
$username = 'root';
$password = 'root';

## API Endpoints

GET /tasks — получить все задачи

GET /tasks/{id} — получить задачу по ID

POST /tasks — создать задачу

PUT /tasks/{id} — обновить задачу

DELETE /tasks/{id} — удалить задачу

## Пример POST запроса

URL:
http://localhost/todo-api/tasks

Headers:
Content-Type: application/json

Body:
{
  "title": "Test Task",
  "description": "Test description",
  "status": "pending"
}

## Тестирование

API тестировался с помощью Postman

## Особенности реализации

- чистый PHP без фреймворков
- REST архитектура
- использование PDO
- защита от SQL injection через prepared statements
- JSON ответы
- простая маршрутизация через index.php
- базовая валидация данных

## Автор

Junior PHP Developer Test Project