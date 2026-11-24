# Customer

Клиент

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **number** |  | [readonly] [default to undefined]
**name** | **string** |  | [default to undefined]
**address** | **string** |  | [default to undefined]
**TIN** | **string** |  | [default to undefined]
**type_id** | **number** |  | [default to undefined]
**type** | [**CustomerType**](CustomerType.md) |  | [readonly] [default to undefined]

## Example

```typescript
import { Customer } from './api';

const instance: Customer = {
    id,
    name,
    address,
    TIN,
    type_id,
    type,
};
```

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)
