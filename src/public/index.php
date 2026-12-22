<?php
// public/index.php — единая точка входа (front controller).
// Веб-сервер отправляет сюда ВСЕ запросы, а дальше работает наш маршрутизатор.

declare(strict_types=1);

// --- TODO 1.1. Пути к каталогам проекта ---
// Константы нужны, чтобы подключать файлы независимо от того, откуда запущен сервер.
define('BASE_PATH', dirname(__DIR__));        // корень проекта (на уровень выше public/)
define('APP_PATH', BASE_PATH . '/app');       // каталог app/

require APP_PATH . '/autoload.php';           // автозагрузка классов: находит файл по имени класса
require APP_PATH . '/helpers.php';            // функции e(), view(), redirect(), notFound(), config()

// --- TODO 1.2. Маршрутизатор, таблица маршрутов и обработка запроса ---
$router = new App\Core\Router();              // создаём маршрутизатор
require BASE_PATH . '/routes/web.php';        // в этом файле маршруты добавляются в $router

// $_SERVER['REQUEST_METHOD'] — метод запроса (GET или POST),
// $_SERVER['REQUEST_URI']    — адрес (например, /lessons/5?status=marked)
try {
    $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (Throwable $e) {
    // Любая ошибка в коде приложения не должна показывать пользователю пустую страницу
    http_response_code(500);
    view('errors/500', ['message' => $e->getMessage()]);
}
