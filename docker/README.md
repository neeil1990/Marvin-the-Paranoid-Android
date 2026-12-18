# Локальная разработка

Сервисы Docker Compose включают Nginx, PHP-FPM с Composer, PostgreSQL и Redis.
Приложение доступно по адресу http://localhost:8080.

Для первого запуска скопируйте .env.example в .env, затем выполните в PowerShell

```powershell
docker compose up -d --build
docker compose exec app sh -c 'mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs storage/app/public bootstrap/cache && chown -R www-data:www-data storage bootstrap/cache'
docker compose exec -e COMPOSER_ALLOW_SUPERUSER=1 app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
```

Для последующих запусков достаточно `docker compose up -d`.

```powershell
docker compose exec app php artisan --version
docker compose logs -f
docker compose stop
```

PostgreSQL, Redis, storage и bootstrap/cache используют именованные volumes.
При удалении volumes данные в них будут потеряны.