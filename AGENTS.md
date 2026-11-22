# AGENTS.md

## Структура

- Единственный TypeSpec-проект — `packages/spec/tsp/`. В корне нет `package.json`, `tspconfig.yaml`, исходников, тестов, линтеров и CI: все команды запускаются из `packages/spec/tsp`, не из корня.
- `main.tsp` — только импорты и `@service(#{ title: "Steel Planner" })`; модели разнесены по `common/` и `domain/`. `@route` и операций нет, поэтому в OpenAPI `paths: {}`, а HTTP-маршруты задаёт сервер.
- Все TypeSpec-файлы объявляют один и тот же `namespace SteelPlanner;` (импорты — до `namespace`): эмиттер выпускает только модели внутри namespace сервиса. Глобальные модели исчезнут из `components.schemas`, дочерние неймспейсы переименуют схемы в `Customers.Customer` и т.п.
- Все модели подключают `...BaseEntity` из `common/base.tsp` (`@key` + `@visibility(Lifecycle.Read)` для `id`). Связи задаются полями `*_id: int32` (без `@relationship`) и дублирующими их вложенными полями модели (`customer: Customer`, `structure: Structure`, `reportedBy: User`) с `@visibility(Lifecycle.Read)` — в OpenAPI это `readOnly: true`. Русские `@doc` и snake_case-имена полей намеренны; `reportedBy` — исключение, так как `reported_by` уже занято.

## Команды

- Проверка/сборка: `npm exec tsp -- compile .` (из `packages/spec/tsp`). Установленный TypeSpec 1.18 требует подкоманду `compile`: `npm exec tsp` и `npm exec tsp -- --emit ...` только печатают help и завершаются с ошибкой.
- `tspconfig.yaml` подключает только `@typespec/openapi3` → `tsp-output/schema/openapi.yaml` (OpenAPI 3.1.0). `@typespec/http-client-js` здесь не установлен; без операций его подключение даёт `can't-find-client`, поэтому не добавлять его безрезультатно.
- `tsp-output/` и `dist/` заигнорированы локальным `.gitignore` — сгенерированные файлы не коммитить.
