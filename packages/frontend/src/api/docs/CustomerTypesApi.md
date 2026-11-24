# CustomerTypesApi

All URIs are relative to *http://localhost*

|Method | HTTP request | Description|
|------------- | ------------- | -------------|
|[**customerTypesList**](#customertypeslist) | **GET** /customer-types | |
|[**customerTypesRead**](#customertypesread) | **GET** /customer-types/{id} | |

# **customerTypesList**
> Array<CustomerType> customerTypesList()


### Example

```typescript
import {
    CustomerTypesApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new CustomerTypesApi(configuration);

const { status, data } = await apiInstance.customerTypesList();
```

### Parameters
This endpoint does not have any parameters.


### Return type

**Array<CustomerType>**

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

# **customerTypesRead**
> CustomerType customerTypesRead()


### Example

```typescript
import {
    CustomerTypesApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new CustomerTypesApi(configuration);

let id: number; // (default to undefined)

const { status, data } = await apiInstance.customerTypesRead(
    id
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **id** | [**number**] |  | defaults to undefined|


### Return type

**CustomerType**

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

