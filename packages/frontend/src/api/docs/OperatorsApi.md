# OperatorsApi

All URIs are relative to *http://localhost*

|Method | HTTP request | Description|
|------------- | ------------- | -------------|
|[**operatorsCreate**](#operatorscreate) | **POST** /operators | |
|[**operatorsDelete**](#operatorsdelete) | **DELETE** /operators/{id} | |
|[**operatorsList**](#operatorslist) | **GET** /operators | |
|[**operatorsRead**](#operatorsread) | **GET** /operators/{id} | |
|[**operatorsUpdate**](#operatorsupdate) | **PATCH** /operators/{id} | |

# **operatorsCreate**
> Operator operatorsCreate(createOperator)


### Example

```typescript
import {
    OperatorsApi,
    Configuration,
    CreateOperator
} from './api';

const configuration = new Configuration();
const apiInstance = new OperatorsApi(configuration);

let createOperator: CreateOperator; //

const { status, data } = await apiInstance.operatorsCreate(
    createOperator
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **createOperator** | **CreateOperator**|  | |


### Return type

**Operator**

### Authorization

[BearerAuth](../README.md#BearerAuth)

### HTTP request headers

 - **Content-Type**: application/json
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
|**200** | The request has succeeded. |  -  |
|**400** | Ошибка API |  -  |
|**404** | Ошибка API |  -  |
|**409** | Ошибка API |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

# **operatorsDelete**
> operatorsDelete()


### Example

```typescript
import {
    OperatorsApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new OperatorsApi(configuration);

let id: number; // (default to undefined)

const { status, data } = await apiInstance.operatorsDelete(
    id
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **id** | [**number**] |  | defaults to undefined|


### Return type

void (empty response body)

### Authorization

[BearerAuth](../README.md#BearerAuth)

### HTTP request headers

 - **Content-Type**: Not defined
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
|**204** | There is no content to send for this request, but the headers may be useful.  |  -  |
|**400** | Ошибка API |  -  |
|**404** | Ошибка API |  -  |
|**409** | Ошибка API |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

# **operatorsList**
> Array<Operator> operatorsList()


### Example

```typescript
import {
    OperatorsApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new OperatorsApi(configuration);

const { status, data } = await apiInstance.operatorsList();
```

### Parameters
This endpoint does not have any parameters.


### Return type

**Array<Operator>**

### Authorization

[BearerAuth](../README.md#BearerAuth)

### HTTP request headers

 - **Content-Type**: Not defined
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
|**200** | The request has succeeded. |  -  |
|**400** | Ошибка API |  -  |
|**404** | Ошибка API |  -  |
|**409** | Ошибка API |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

# **operatorsRead**
> Operator operatorsRead()


### Example

```typescript
import {
    OperatorsApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new OperatorsApi(configuration);

let id: number; // (default to undefined)

const { status, data } = await apiInstance.operatorsRead(
    id
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **id** | [**number**] |  | defaults to undefined|


### Return type

**Operator**

### Authorization

[BearerAuth](../README.md#BearerAuth)

### HTTP request headers

 - **Content-Type**: Not defined
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
|**200** | The request has succeeded. |  -  |
|**400** | Ошибка API |  -  |
|**404** | Ошибка API |  -  |
|**409** | Ошибка API |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

# **operatorsUpdate**
> Operator operatorsUpdate(updateOperator)


### Example

```typescript
import {
    OperatorsApi,
    Configuration,
    UpdateOperator
} from './api';

const configuration = new Configuration();
const apiInstance = new OperatorsApi(configuration);

let id: number; // (default to undefined)
let updateOperator: UpdateOperator; //

const { status, data } = await apiInstance.operatorsUpdate(
    id,
    updateOperator
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **updateOperator** | **UpdateOperator**|  | |
| **id** | [**number**] |  | defaults to undefined|


### Return type

**Operator**

### Authorization

[BearerAuth](../README.md#BearerAuth)

### HTTP request headers

 - **Content-Type**: application/json
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
|**200** | The request has succeeded. |  -  |
|**400** | Ошибка API |  -  |
|**404** | Ошибка API |  -  |
|**409** | Ошибка API |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

