# Marvin, the Paranoid Android

Локальный AI-ассистент с веб-чатом, названный в честь андроида из «Автостопом по галактике». Пользователь пишет сообщение в браузере, Laravel передаёт диалог в Ollama, а Qwen 3 1.7B генерирует ответ. После загрузки модели запросы обрабатываются локально.

## Стек

| Компонент | Назначение |
| --- | --- |
| Laravel 13, PHP 8.4 / PHP-FPM | Маршруты, обработка запросов и передача потока ответа |
| Nginx | Принимает HTTP-запросы и передаёт PHP-запросы в PHP-FPM |
| Blade, Tailwind CSS 4, JavaScript | Интерфейс чата, ввод и отображение ответов |
| Node.js 22, npm, Vite 8 | Разработка и сборка фронтенда, автоматическое обновление |
| Ollama, Qwen 3 1.7B | Локальный запуск модели и генерация текста |
| PostgreSQL 17 | База Laravel, в том числе для сессий и очередей по примеру конфигурации |
| Redis 7 | Кэш Laravel по примеру конфигурации |
| Docker Compose | Запуск сервисов и хранение данных в volumes |

## Как проходит запрос

~~~text
Браузер
  ├─ GET / → Nginx → PHP-FPM / Laravel → Blade
  ├─ CSS и JS → Vite (разработка) или public/build (сборка)
  └─ POST /chat → Nginx → Laravel ChatController::send()
                             ↓ HTTP /api/chat
                           Ollama → Qwen 3 1.7B
                             ↓ поток NDJSON
                  Laravel → Nginx → браузер
~~~

1. JavaScript отправляет сообщение и последние сообщения диалога в `POST /chat`.
2. Laravel проверяет входные данные и отправляет их в `http://ollama:11434/api/chat` внутри сети Compose.
3. Ollama загружает модель в память и возвращает ответ по частям. Laravel передаёт поток браузеру.
4. Интерфейс добавляет текст по мере получения. История чатов хранится в `localStorage` браузера.

Сейчас история чатов в PostgreSQL не сохраняется. MCP для обычного диалога не используется. По умолчанию Ollama работает на CPU, GPU в Compose не настроен.

## Запуск

Нужны Docker и Docker Compose. PHP, Composer и Node.js на Windows устанавливать не требуется.

Для нового экземпляра скопируйте `.env.example` в `.env`. В PowerShell

~~~powershell
Copy-Item .env.example .env
~~~

Из корня проекта запустите сервисы и установите зависимости PHP внутри контейнера

~~~sh
docker compose up -d --build
docker compose exec app composer install
~~~

Для нового `.env` с пустым `APP_KEY` создайте ключ. Затем выполните миграции и скачайте модель

~~~sh
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
docker compose exec ollama ollama pull qwen3:1.7b
~~~

Первый запуск скачивает образы и модель размером около 1,4 ГБ. Сервис `node` устанавливает npm-зависимости при первом запуске и запускает Vite.

Откройте [http://localhost:8080](http://localhost:8080). Vite доступен на [http://localhost:5173](http://localhost:5173) для разработки.

## Конфигурация

В `.env` можно задать адрес Ollama и имя загруженной модели

~~~dotenv
OLLAMA_URL=http://ollama:11434
OLLAMA_MODEL=qwen3:1.7b
~~~

При смене модели сначала загрузите её командой `ollama pull` в контейнере. Настройки читаются через `config/services.php`. Если конфигурация закэширована, обновите её командой `docker compose exec app php artisan config:clear`.

Модели хранятся в volume `ollama_data`, данные PostgreSQL в `postgres_data`, данные Redis в `redis_data`. Зависимости Node.js находятся в `node_modules`.

## Полезные команды

~~~sh
docker compose ps
docker compose logs -f app nginx node ollama
docker compose exec ollama ollama list
docker compose exec app php artisan test
docker compose exec node npm run build
docker compose down
~~~

Обычный `docker compose down` сохраняет именованные volumes и скачанную модель.

## Где находится код

- `routes/web.php` — маршруты страницы и чата.
- `app/Http/Controllers/ChatController.php` — запрос к Ollama и передача потока.
- `resources/views/welcome.blade.php` — разметка интерфейса.
- `resources/js/app.js` — отправка сообщений, история и обработка потока.
- `resources/css/app.css` — стили Tailwind.
- `compose.yaml`, `Dockerfile`, `docker/nginx/default.conf` — конфигурация контейнеров.
