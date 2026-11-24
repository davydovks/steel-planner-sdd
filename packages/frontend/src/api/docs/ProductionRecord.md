# ProductionRecord

Запись о производстве (сборка структур)

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **number** |  | [readonly] [default to undefined]
**structure_id** | **number** |  | [default to undefined]
**structure** | [**Structure**](Structure.md) |  | [readonly] [default to undefined]
**stage_id** | **number** |  | [default to undefined]
**stage** | [**Stage**](Stage.md) |  | [readonly] [default to undefined]
**operator_id** | **number** |  | [default to undefined]
**operator** | [**Operator**](Operator.md) |  | [readonly] [default to undefined]
**quantity** | **number** |  | [default to undefined]
**timestamp** | **string** |  | [default to undefined]
**reported_by** | **number** |  | [default to undefined]
**reporter** | [**User**](User.md) |  | [readonly] [default to undefined]

## Example

```typescript
import { ProductionRecord } from './api';

const instance: ProductionRecord = {
    id,
    structure_id,
    structure,
    stage_id,
    stage,
    operator_id,
    operator,
    quantity,
    timestamp,
    reported_by,
    reporter,
};
```

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)
