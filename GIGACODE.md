# steel-planner — GIGACODE.md

## Команды

```
npm exec tsp -- --emit @typespec/openapi3    # генерация OpenAPI 3.1.0
npm exec tsp -- --emit @typespec/http-client-js  # генерация JS-клиента
npm exec tsp                                 # оба эмиттера (из tspconfig.yaml)
```

Нет `scripts` в `package.json` — всегда вызывай `tsp` через `npm exec`.

## Архитектура

- **TypeSpec** (`main.tsp`) — единственный источник схемы API. Определяет 11 моделей: справочники (CustomerType, Role, Stage), клиенты/заказы (Customer, Order), металлоконструкции/детали (Structure, Part, PartQuantity), пользователи/исполнители (User, Operator, Qualification), производство (Production, Fabrication).
- **Эмиттеры**: `@typespec/openapi3` → `{output-dir}/schema`, `@typespec/http-client-js` → `{output-dir}/clients/js`.
- Выходные директории: `tsp-output/`, `dist/`, `{output-dir}/schema`, `{output-dir}/clients/js` (заигнорены).

## Важное

- В `main.tsp` нет `@service`/`@route`/интерфейсов — только модели. API-маршруты задаются на стороне сервера.
- Все модели используют `@key id: int32`. Связи между сущностями — через `*_id` поля (без явных `@relationship`).
