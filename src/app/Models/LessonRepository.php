<?php
// app/Models/LessonRepository.php — работа с данными о занятиях.
// Данные хранятся в файле storage/lessons.json в формате JSON.

declare(strict_types=1);

namespace App\Models;

class LessonRepository
{
    private string $file;

    public function __construct()
    {
        $this->file = BASE_PATH . '/storage/lessons.json';
    }

    // --- TODO 3.1. Метод all() — вернуть все занятия ---
    public function all(): array
    {
        $json = file_get_contents($this->file);
        return json_decode($json, true) ?? [];
    }

    // --- TODO 3.2. Метод find() — найти занятие по id ---
    public function find(int $id): ?array
    {
        foreach ($this->all() as $lesson) {
            if ((int) $lesson['id'] === $id) {
                return $lesson;
            }
        }
        return null;
    }

    // --- TODO 3.3. Метод byGroup() — занятия конкретной группы ---
    // Используется на странице просмотра группы.
    public function byGroup(int $groupId): array
    {
        return array_values(array_filter(
            $this->all(),
            fn($lesson) => (int) $lesson['group_id'] === $groupId
        ));
    }

    // --- TODO 3.4. Метод add() — добавить новое занятие ---
    // Генерирует id как max(существующих) + 1, дописывает запись и сохраняет файл.
    public function add(array $data): array
    {
        $lessons = $this->all();

        // Вычисляем следующий id
        $ids = array_column($lessons, 'id');
        $newId = ($ids ? max($ids) : 0) + 1;

        // Собираем новую запись: id всегда первый
        $lesson = ['id' => $newId] + $data;
        $lessons[] = $lesson;

        // Сохраняем в файл; LOCK_EX блокирует файл на время записи
        file_put_contents(
            $this->file,
            json_encode($lessons, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
            LOCK_EX
        );

        return $lesson;
    }
}
