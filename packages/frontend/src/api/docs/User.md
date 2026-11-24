# User

Системный пользователь (например, мастер или отчетчик)

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **number** |  | [readonly] [default to undefined]
**role_id** | **number** |  | [default to undefined]
**role** | [**Role**](Role.md) |  | [readonly] [default to undefined]
**first_name** | **string** |  | [default to undefined]
**last_name** | **string** |  | [default to undefined]
**email** | **string** |  | [default to undefined]

## Example

```typescript
import { User } from './api';

const instance: User = {
    id,
    role_id,
    role,
    first_name,
    last_name,
    email,
};
```

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)
