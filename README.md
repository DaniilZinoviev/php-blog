# PHP Блог

Блог на чистом PHP без фреймворков с шаблонизатором Smarty

## Запуск

Для локального запуска следует запустить следующие команды:
- `cp .env.example .env`
- `docker compose up -d --build`

Для остановки контейнера, следует запустить:
- `docker compose down -v`

Для добавления данных для предпросмотра:
- `docker compose exec php php bin/seed.php`