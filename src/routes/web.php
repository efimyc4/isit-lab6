<?php
// routes/web.php — таблица маршрутов приложения.
// Этот файл подключается из public/index.php; переменная $router уже создана.
//
// ВАЖНО: маршруты проверяются по порядку.
// /lessons/create должен стоять ПЕРЕД /lessons/{id},
// иначе слово "create" будет интерпретировано как id занятия.

use App\Controllers\GroupController;
use App\Controllers\HomeController;
use App\Controllers\LessonController;

// Главная страница
$router->get('/', [HomeController::class, 'index']);

// Список занятий (GET /lessons?status=planned)
$router->get('/lessons', [LessonController::class, 'index']);

// Форма создания занятия — ПЕРЕД /lessons/{id}!
$router->get('/lessons/create', [LessonController::class, 'create']);

// Сохранение нового занятия
$router->post('/lessons', [LessonController::class, 'store']);

// Карточка одного занятия
$router->get('/lessons/{id}', [LessonController::class, 'show']);

// Список групп
$router->get('/groups', [GroupController::class, 'index']);

// Карточка одной группы
$router->get('/groups/{id}', [GroupController::class, 'show']);
