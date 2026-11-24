# Steel Planner

Проект строится по спецификации TypeSpec: из неё генерируются TypeScript-клиент для Vue 3 и серверные заглушки для Laravel. Готовое приложение включает аутентификацию по Bearer-токену и демонстрационный CRUD клиентов.

## Состав

- `packages/spec/tsp` — TypeSpec-спецификация, OpenAPI 3.1 и конфигурация OpenAPI Generator.
- `packages/frontend` — Vue 3 + TypeScript + Vite: login, хранилище токена, CRUD `/customers` на сгенерированном клиенте.
- `packages/backend` — Laravel 13 + Sanctum + PostgreSQL: 13 реализаций сгенерированных API-интерфейсов, миграции, сидеры, Eloquent-модели.

## Быстрый запуск

Требуются Node.js/npm, Java 17+, PHP 8.3, Composer и PostgreSQL.

### 1. Спецификация и кодогенерация

```bash
cd packages/spec/tsp
npm install
npm run spec:generate
npm run codegen
```

`spec:generate` пишет `tsp-output/schema/openapi.yaml`. `codegen` обновляет `packages/frontend/src/api` и `packages/backend/generated`, а для бэкенда автоматически запускает `scripts/patch-generated.php` (исправляет известные баги шаблона `php-laravel`). Сгенерированные исходники коммитятся, `tsp-output/` — нет.

### 2. Backend

```bash
cd packages/backend
composer install
cp .env.example .env
php artisan key:generate
createdb steel_planner  # если база ещё не создана
php artisan migrate --seed
php artisan serve
```

По умолчанию используется PostgreSQL через сокет `/var/run/postgresql`, база `steel_planner`, пользователь `user`. Parameters подключения можно переопределить в `.env`. Сидер создаёт пользователя `admin@steel-planner.local` с паролем `password` (переопределяется через `SEED_ADMIN_PASSWORD`).

API доступен на `http://localhost:8000/api`. Основные эндпоинты:

- `POST /auth/login` — публичный вход, возвращает `token` и `token_type`;
- `POST /auth/logout`, `GET /auth/me` — требуют `Authorization: Bearer …`;
- CRUD-ресурсы `/customers`, `/orders`, `/structures`, `/parts`, `/part-quantities`, `/users`, `/operators`, `/qualifications`, `/production-records`, `/fabrication-records`;
- read-only `/customer-types`, `/roles`, `/stages`.

### 3. Frontend

```bash
cd packages/frontend
npm install
cp .env.example .env
npm run dev
```

Приложение открывается на `http://localhost:5173`. Vite-проксирует `/api` на `http://localhost:8000`; переменная `VITE_API_BASE_URL` позволяет указать другой адрес API. После входа demo-экран «Клиенты» показывает список, создание, редактирование и удаление.

## Полезные команды

```bash
# Проверка спецификации
cd packages/spec/tsp && npm run spec:generate

# Генерация только одной стороны
npm run codegen:frontend
npm run codegen:backend

# Повторное исправление сгенерированных Laravel-заглушек
cd packages/backend && composer patch-generated

# Проверки бэкенда
php artisan route:list --path=api
find generated app database scripts -name '*.php' -exec php -l {} \\;

# Проверки фронтенда
cd packages/frontend && npm run typecheck && npm run build
```

CI в этой итерации не добавлялся.

## Архитектурные решения

- Все HTTP-операции, кроме `/auth/login`, защищены `BearerAuth`. `id` и вложенные связи в ответах доступны только для чтения; мутации принимают внешние ключи (`*_id`).
- Один `users`-table используется и для доменной модели `User`, и для Sanctum. Пароль в TypeSpec write-only, в Laravel хешируется.
- Laravel-реализации не заменяют сгенерированные классы вручную: они реализуют 13 сгенерированных `*ApiInterface` и связываются через `ApiServiceProvider`. После перегенерации достаточно повторить patch-скрипт.
- Из-за ограничения шаблона `php-laravel` вложенное поле `reportedBy` в спецификации названо `reporter`, чтобы не было двух PHP-параметров с одним именем.
