# PartQuantity

Спецификация / Состав структуры (Связь Structure и Part)

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **number** |  | [readonly] [default to undefined]
**structure_id** | **number** |  | [default to undefined]
**structure** | [**Structure**](Structure.md) |  | [readonly] [default to undefined]
**part_id** | **number** |  | [default to undefined]
**part** | [**Part**](Part.md) |  | [readonly] [default to undefined]
**quantity** | **number** |  | [default to undefined]
**position** | **string** |  | [default to undefined]

## Example

```typescript
import { PartQuantity } from './api';

const instance: PartQuantity = {
    id,
    structure_id,
    structure,
    part_id,
    part,
    quantity,
    position,
};
```

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)
