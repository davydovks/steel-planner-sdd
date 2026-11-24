# AGENTS.md

## Структура

- В корне нет `package.json`, `tspconfig.yaml`, исходников, тестов, линтеров и CI. Все команды spec/codegen запускаются из `packages/spec/tsp`, не из корня.
- `packages/spec/tsp/` — единственный TypeSpec-проект. Там же `openapitools.json`, `tspconfig.yaml` и npm-скрипты кодогенератора.
- `packages/frontend/` — Vue 3 + TypeScript + Vite. Сгенерированный `typescript-axios`-клиент лежит в `src/api/` и коммитится; прикладной код — `src/api/client.ts` (axios-интерцептор Bearer), `src/stores/auth.ts`, `src/views/`, `src/router/`.
- `packages/backend/` — Laravel 13 + Sanctum + PostgreSQL. Сгенерированные `php-laravel`-заглушки лежат в `generated/` и коммитится; реализации интерфейсов — в `app/Services/Api/`, DI — `app/Providers/ApiServiceProvider.php`, Eloquent-модели — `app/Models/`, миграции и сидеры — `database/`. `bootstrap/app.php` включает `api:` routing и отключает guest-redirect, чтобы неавторизованные API-запросы получали JSON 401, а не ошибку «Route [login] not defined».
- `main.tsp` — импорты, `using Http`/`using Versioning` и блок `namespace SteelPlanner` с `@service`, `@versioned(Versions)` и enum'ом версии (`info.version: v1`). Блок обязателен: blockless namespace нельзя объявлять после других деклараций. Импортируются `common/`, `domain/`, `api/routes.tsp` и `api/auth.tsp`.
- Все TypeSpec-файлы объявляют один и тот же `namespace SteelPlanner;` (импорты — до `namespace`): эмиттер выпускает только модели внутри namespace сервиса. Глобальные модели исчезнут из `components.schemas`, дочерние неймспейсы переименуют схемы в `Customers.Customer` и т.п.
- Все модели подключают `...BaseEntity` из `common/base.tsp` (`@key` + `@visibility(Lifecycle.Read)` для `id`). Связи задаются полями `*_id: int32` (без `@relationship`) и дублирующими их вложенными полями модели (`customer: Customer`, `structure: Structure`, `role: Role`, `reporter: User`) с `@visibility(Lifecycle.Read)` — в OpenAPI это `readOnly: true`. Это намеренно: мутации принимают только внешние ключи, а `id` для read/update/delete берётся из URL. Русские `@doc` и snake_case-имена полей намеренны.
- Вложенное поле `reportedBy` переименовано в `reporter`: генератор PHP создавал два одинаковых параметра конструктора для пары `reported_by` + `reportedBy`, что было фатальной синтаксической ошибкой.
- `api/routes.tsp`: `import "@typespec/http"` **и** `using Http` обязательны. Интерфейсы помечены `@tag` и `@useAuth(BearerAuth)`; все операции возвращают `| ApiError`; тела `POST`/`PATCH` используют `Create<X>`/`Update<X>` (отдельные схемы без `id` и связей). `CustomerType`, `Role`, `Stage` — только `GET list/read`; остальные 10 моделей — полный CRUD. Пути `/production-records` и `/fabrication-records` соответствуют `ProductionRecord`/`FabricationRecord`.
- `api/auth.tsp`: `POST /auth/login`, `POST /auth/logout`, `GET /auth/me`, модели `LoginRequest`, `AuthToken`. `Auth.login()` публичный, `logout`/`me` используют `@useAuth(BearerAuth)`. Namespace-level `@useAuth` удалён, иначе login тоже стал бы защищённым.
- `common/errors.tsp`: `@error model ApiError` с `@statusCode statusCode: 400 | 404 | 409` (файлу нужен `using Http;`).
- Идентификация — одна таблица `users`: доменная `User` расширена `email` и write-only `password` (`@visibility(Lifecycle.Create, Lifecycle.Update)`); пароль хешируется в Laravel через cast `hashed`. Сидер создаёт `admin@steel-planner.local` / `password` (переопределяется `SEED_ADMIN_PASSWORD`).

## Команды

- Спека: `cd packages/spec/tsp && npm run spec:generate` (= `npm exec tsp -- compile .`). TypeSpec 1.18 требует подкоманду `compile`: `npm exec tsp` и `npm exec tsp -- --emit ...` только печатают help.
- `tspconfig.yaml` подключает `@typespec/openapi3` → `tsp-output/schema/openapi.yaml` (OpenAPI 3.1.0). `output-file: openapi.yaml` задан явно: с `@versioned` имя по умолчанию становится `openapi.v1.yaml`. `@typespec/versioning` установлен.
- Кодогенерация: `cd packages/spec/tsp && npm run codegen`, либо `npm run codegen:frontend` / `npm run codegen:backend`. CLI — `@openapitools/openapi-generator-cli` 7.27.0; нужен `java` в `PATH` (JAR в `node_modules/.../versions/`). `openapitools.json`: `frontend-ts` → `../../frontend/src/api`, `backend-laravel` → `../../backend/generated`.
- `npm run codegen:backend` автоматически вызывает `php ../../backend/scripts/patch-generated.php`. Патч исправляет известные баги шаблона: дубли `ApiError` в union-типах интерфейсов, `response()->abort(500)`, три одинаковых `instanceof ApiError` (статус берётся из `ApiError.code`), имя JSON-поля `TIN` и idempotent-ную установку `auth:sanctum` на маршруты, кроме login.
- Фронтенд: `cd packages/frontend && npm install && npm run dev` (http://localhost:5173, Vite-прокси `/api` → `http://localhost:8000`), `npm run build` (vue-tsc + vite), `npm run typecheck`. `VITE_API_BASE_URL` по умолчанию `/api`.
- Бэкенд: `cd packages/backend && composer install && cp .env.example .env && php artisan key:generate && php artisan migrate --seed && php artisan serve`. БД по умолчанию PostgreSQL `steel_planner` через сокет `/var/run/postgresql`, пользователь `user`; при необходимости создаётся `createdb steel_planner`. Сгенерированные маршруты подключены в `routes/api.php`; `bootstrap/app.php` включает `api:` routing.
- `tsp-output/`, `dist/`, `node_modules/`, `vendor/`, `.env` заигнорированы. Сгенерированные клиент и серверные заглушки коммитим; коммитить только исходники, не `node_modules/`. CI в этой итерации нет.

## Проверки

- `npm run spec:generate` — успешная компиляция; в спецификации 29 путей, 59 операций, 3 пути `/auth/*`.
- `npm run codegen` — оба генератора без ошибок; `php scripts/patch-generated.php` idempotentен.
- `cd packages/backend && composer patch-generated` (или `php scripts/patch-generated.php`) — все PHP-файлы проходят `php -l`, повторный запуск ничего не меняет.
- `php artisan route:list --path=api` — маршруты `/api/auth/*` и CRUD; `login` без `auth:sanctum`, остальные с ним.
- Smoke API: `POST /api/auth/login` → token, `GET /api/auth/me` с Bearer → пользователь, `GET /api/customers` → список, отсутствующая запись → 404, без токена → 401, `POST /api/auth/logout` → 204.
- `cd packages/frontend && npm run build` — успешная сборка; через Vite-прокси те же API-запросы доступны по `/api`.
