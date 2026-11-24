# FabricationRecord

Запись о заготовке деталей

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **number** |  | [readonly] [default to undefined]
**part_id** | **number** |  | [default to undefined]
**part** | [**Part**](Part.md) |  | [readonly] [default to undefined]
**operator_id** | **number** |  | [default to undefined]
**operator** | [**Operator**](Operator.md) |  | [readonly] [default to undefined]
**quantity** | **number** |  | [default to undefined]
**timestamp** | **string** |  | [default to undefined]
**reported_by** | **number** |  | [default to undefined]
**reporter** | [**User**](User.md) |  | [readonly] [default to undefined]

## Example

```typescript
import { FabricationRecord } from './api';

const instance: FabricationRecord = {
    id,
    part_id,
    part,
    operator_id,
    operator,
    quantity,
    timestamp,
    reported_by,
    reporter,
};
```

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)
