# AGENTS.md

## Структура

- Единственный TypeSpec-проект — `packages/spec/tsp/`. В корне нет `package.json`, `tspconfig.yaml`, исходников, тестов, линтеров и CI: все команды запускаются из `packages/spec/tsp`, не из корня.
- `main.tsp` — импорты, `using Http`/`using Versioning` и блок `namespace SteelPlanner` с `@service`, `@versioned(Versions)`, `@useAuth(BearerAuth)` и enum'ом версии. Блок обязателен: blockless namespace нельзя объявлять после других деклараций; `info.version` берётся из имени члена enum (`v1`). Модели разнесены по `common/` и `domain/`, HTTP-роуты — в `api/routes.tsp`.
- Все TypeSpec-файлы объявляют один и тот же `namespace SteelPlanner;` (импорты — до `namespace`): эмиттер выпускает только модели внутри namespace сервиса. Глобальные модели исчезнут из `components.schemas`, дочерние неймспейсы переименуют схемы в `Customers.Customer` и т.п.
- Все модели подключают `...BaseEntity` из `common/base.tsp` (`@key` + `@visibility(Lifecycle.Read)` для `id`). Связи задаются полями `*_id: int32` (без `@relationship`) и дублирующими их вложенными полями модели (`customer: Customer`, `structure: Structure`, `reportedBy: User`) с `@visibility(Lifecycle.Read)` — в OpenAPI это `readOnly: true`. Это намеренно: мутации принимают только внешние ключи, а `id` для read/update/delete берётся из URL. Русские `@doc` и snake_case-имена полей намеренны; `reportedBy` — исключение, так как `reported_by` уже занято.
- `api/routes.tsp` требует `import "@typespec/http"` **и** `using Http` — без `using Http` все HTTP-декораторы дают `invalid-ref`. Интерфейсы помечены `@tag`, все операции возвращают `| ApiError`, тела `POST`/`PATCH` используют `Create<X>`/`Update<X>` (отдельные схемы без `id` и связей). `CustomerType`, `Role`, `Stage` — только `GET list/read`; остальные модели — полный CRUD. Пути `/production-records` и `/fabrication-records` соответствуют моделям `ProductionRecord` и `FabricationRecord`.
- `common/errors.tsp`: `@error model ApiError` с `@statusCode statusCode: 400 | 404 | 409` (файлу тоже нужен `using Http;`) — это даёт типизированные 400/404/409 вместо `default`.

## Команды

- Проверка/сборка: `npm exec tsp -- compile .` (из `packages/spec/tsp`). Установленный TypeSpec 1.18 требует подкоманду `compile`: `npm exec tsp` и `npm exec tsp -- --emit ...` только печатают help и завершаются с ошибкой.
- `tspconfig.yaml` подключает `@typespec/openapi3` → `tsp-output/schema/openapi.yaml` (OpenAPI 3.1.0). `output-file: openapi.yaml` задан явно: с `@versioned` имя по умолчанию становится `openapi.v1.yaml`. Зависимость `@typespec/versioning` уже установлена. `@typespec/http-client-js` не установлен; для генерации клиента нужно добавить зависимость и эмиттер.
- `tsp-output/` и `dist/` заигнорированы локальным `.gitignore` — сгенерированные файлы не коммитить.
