# Steel Planner

Проект строится по спецификации TypeSpec: из неё генерируются TypeScript-клиент для Vue 3 и серверные заглушки для Laravel. Готовое приложение включает аутентификацию по Bearer-токену и демонстрационный CRUD клиентов.

## Стек

- `packages/spec/tsp` — TypeSpec-спецификация, OpenAPI 3.1, конфигурация OpenAPI Generator.
- `packages/frontend` — Vue 3 + TypeScript + Vite, Pinia, Vue Router.
- `packages/backend` — Laravel 13 + Sanctum + PostgreSQL.

Сгенерированные клиент (`packages/frontend/src/api`) и серверные заглушки (`packages/backend/generated`) уже закоммичены. Для обычного запуска приложения Java и кодогенерация не нужны.

## Требования

- PHP 8.3+, Composer
- PostgreSQL 14+
- Node.js 20+, npm

Для перегенерации API-клиента и серверных заглушек дополнительно нужен Java 17+.

## Настройка базы данных

По умолчанию backend подключается к PostgreSQL через сокет `/var/run/postgresql`:

- база: `steel_planner`
- пользователь: `user`
- пароль: пустой
- порт: `5432`

Эти значения заданы в `packages/backend/.env.example` и могут быть переопределены в `packages/backend/.env`.

Создайте базу (если её ещё нет):

```bash
createdb -h /var/run/postgresql -U user steel_planner
```

Если база уже существует и нужно привести её к чистому состоянию:

```bash
dropdb -h /var/run/postgresql -U user --if-exists steel_planner
createdb -h /var/run/postgresql -U user steel_planner
```

## Запуск backend

```bash
cd packages/backend
composer install
cp .env.example .env      # только если .env ещё не создан
php artisan key:generate  # только если APP_KEY ещё не задан
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8000
```

После запуска API доступен на `http://127.0.0.1:8000/api`.

Сидер создаёт пользователя для входа:

- email: `admin@steel-planner.local`
- пароль: `password`

Пароль сидера можно переопределить переменной `SEED_ADMIN_PASSWORD` перед запуском `php artisan migrate --seed`.

Для повторного развёртывания на уже настроенной базе достаточно:

```bash
cd packages/backend
composer install
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8000
```

Для полного сброса данных в существующей базе:

```bash
php artisan migrate:fresh --seed
```

## Запуск frontend

```bash
cd packages/frontend
npm install
npm run dev
```

Приложение откроется на `http://127.0.0.1:5173`.

Vite проксирует запросы `/api` на `http://127.0.0.1:8000`, поэтому backend должен быть запущен. Базовый URL API можно изменить через `VITE_API_BASE_URL` (см. `packages/frontend/.env.example`).

## Сборка

Сборка frontend:

```bash
cd packages/frontend
npm run build
```

Результат попадает в `packages/frontend/dist/`.

Проверка типов frontend:

```bash
cd packages/frontend
npm run typecheck
```

Отдельной сборки backend не требуется; перед запуском достаточно установить PHP-зависимости и выполнить миграции.

## Быстрая проверка

Проверка, что backend отвечает:

```bash
curl -sS -o /dev/null -w '%{http_code}\n' http://127.0.0.1:8000/up
```

Проверка входа и защищённого API:

```bash
TOKEN=$(curl -sS -X POST http://127.0.0.1:8000/api/auth/login \
  -H 'Content-Type: application/json' \
  -d '{"email":"admin@steel-planner.local","password":"password"}' \
  | python3 -c 'import sys,json; print(json.load(sys.stdin)["token"])')

curl -sS -o /dev/null -w '%{http_code}\n' \
  http://127.0.0.1:8000/api/customers \
  -H "Authorization: Bearer $TOKEN"
```

Оба запроса должны вернуть `200`.

## Перегенерация по спецификации

Этот шаг нужен только при изменении TypeSpec-спецификации.

```bash
cd packages/spec/tsp
npm install
npm run spec:generate
npm run codegen
```

`spec:generate` создаёт `tsp-output/schema/openapi.yaml`. `codegen` обновляет `packages/frontend/src/api` и `packages/backend/generated`. После генерации backend-стабов автоматически запускается `packages/backend/scripts/patch-generated.php`.

Полезные команды:

```bash
# Только спецификация
cd packages/spec/tsp && npm run spec:generate

# Только frontend/backend генерация
cd packages/spec/tsp && npm run codegen:frontend
cd packages/spec/tsp && npm run codegen:backend

# Повторно применить патч к сгенерированным Laravel-стабам
cd packages/backend && composer patch-generated

# Маршруты API
cd packages/backend && php artisan route:list --path=api
```
