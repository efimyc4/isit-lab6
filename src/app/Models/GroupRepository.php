<?php
// app/Models/GroupRepository.php — работа с данными учебных групп.
// Данные хранятся в файле storage/groups.json в формате JSON.

declare(strict_types=1);

namespace App\Models;

class GroupRepository
{
    private string $file;

    public function __construct()
    {
        // BASE_PATH определена в public/index.php
        $this->file = BASE_PATH . '/storage/groups.json';
    }

    // --- TODO 3.1. Метод all() — получить список всех групп ---
    // Читает JSON-файл и возвращает массив групп.
    public function all(): array
    {
        $json = file_get_contents($this->file);
        return json_decode($json, true) ?? [];
    }

    // --- TODO 3.2. Метод find() — найти группу по id ---
    // Перебирает массив и возвращает нужную запись или null.
    public function find(int $id): ?array
    {
        foreach ($this->all() as $group) {
            if ((int) $group['id'] === $id) {
                return $group;
            }
        }
        return null;
    }
}
