# Order

Заказ

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **number** |  | [readonly] [default to undefined]
**customer_id** | **number** |  | [default to undefined]
**customer** | [**Customer**](Customer.md) |  | [readonly] [default to undefined]
**name** | **string** |  | [default to undefined]
**due_date** | **string** |  | [default to undefined]

## Example

```typescript
import { Order } from './api';

const instance: Order = {
    id,
    customer_id,
    customer,
    name,
    due_date,
};
```

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)
