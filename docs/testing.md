# Результаты проверки маршрутов (Шаг 4)

Проверка выполнена командой `curl` после запуска встроенного PHP-сервера:

```bash
php -S localhost:8000 -t public
```

## Таблица проверок

| № | Запрос | Ожидаемый код | Фактический код | Комментарий |
|---|---|---|---|---|
| 1 | GET / | 200 | 200 | Главная страница со статистикой |
| 2 | GET /lessons | 200 | 200 | Список всех занятий |
| 3 | GET /lessons?status=marked | 200 | 200 | Только отмеченные занятия (3 из 7) |
| 4 | GET /lessons/create | 200 | 200 | Форма добавления занятия |
| 5 | GET /lessons/3 | 200 | 200 | Карточка занятия id=3 |
| 6 | GET /lessons/999 | 404 | 404 | Несуществующее занятие |
| 7 | GET /groups | 200 | 200 | Список групп |
| 8 | GET /groups/2 | 200 | 200 | Карточка группы ИСТ-23-2 |
| 9 | GET /nonexistent | 404 | 404 | Несуществующий путь |
| 10 | POST /lessons (без данных) | 422 | 422 | Валидация: обязательные поля не заполнены |
| 11 | POST /lessons (с данными) | 302 | 302 | Успешное создание, редирект на /lessons |
| 12 | POST /groups | 404 | 404 | POST на этот путь не зарегистрирован |

## Команды проверки

```bash
# GET / (200)
curl -s -o /dev/null -w "%{http_code}" http://localhost:8000/

# GET /lessons?status=marked (200)
curl -s -o /dev/null -w "%{http_code}" "http://localhost:8000/lessons?status=marked"

# GET /lessons/999 (404)
curl -s -o /dev/null -w "%{http_code}" http://localhost:8000/lessons/999

# POST без данных (422)
curl -s -o /dev/null -w "%{http_code}" -X POST http://localhost:8000/lessons

# POST с данными (302)
curl -s -o /dev/null -w "%{http_code}" -X POST http://localhost:8000/lessons \
  -d "discipline=Тест&group_id=1&type=Лекция&date=2026-11-01&room=А-100"
```

## Вывод

Все маршруты возвращают ожидаемые HTTP-коды ответов. Маршрутизатор корректно:
- определяет отсутствующие маршруты (404),
- передаёт параметры пути контроллерам,
- различает GET и POST методы.
