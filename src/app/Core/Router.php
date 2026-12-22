<?php
// app/Core/Router.php — маршрутизатор.
// Хранит таблицу маршрутов и сопоставляет входящий запрос с нужным обработчиком.

declare(strict_types=1);

namespace App\Core;

class Router
{
    // Таблица маршрутов: каждый элемент — массив [method, path, handler]
    private array $routes = [];

    // Удобные методы для регистрации маршрутов
    public function get(string $path, array $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, array $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    // --- TODO 2.1. Добавление маршрута в таблицу ---
    // Метод получает HTTP-метод, шаблон пути и обработчик [ClassName::class, 'methodName'],
    // и сохраняет их в массив $this->routes.
    private function add(string $method, string $path, array $handler): void
    {
        $this->routes[] = ['method' => $method, 'path' => $path, 'handler' => $handler];
    }

    // --- ДАНО: dispatch() и match() — трогать нельзя ---

    public function dispatch(string $method, string $uri): void
    {
        // Убираем query string, нормализуем слеш
        $path = rtrim(parse_url($uri, PHP_URL_PATH) ?: '/', '/') ?: '/';

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            $params = $this->match($route['path'], $path);
            if ($params === null) {
                continue;
            }
            [$class, $action] = $route['handler'];
            $controller = new $class();
            $controller->$action(...$params);
            return;
        }

        // --- TODO 2.2. Маршрут не найден — отдать HTTP 404 ---
        http_response_code(404);
        view('errors/404', ['path' => $path]);
    }

    private function match(string $pattern, string $path): ?array
    {
        // Превращаем {id} в именованную группу (?P<id>[^/]+)
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $pattern) . '$#';
        if (!preg_match($regex, $path, $matches)) {
            return null;
        }
        // Оставляем только строковые ключи — это и есть параметры из пути
        return array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
    }
}
