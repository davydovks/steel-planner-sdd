# CustomersApi

All URIs are relative to *http://localhost*

|Method | HTTP request | Description|
|------------- | ------------- | -------------|
|[**customersCreate**](#customerscreate) | **POST** /customers | |
|[**customersDelete**](#customersdelete) | **DELETE** /customers/{id} | |
|[**customersList**](#customerslist) | **GET** /customers | |
|[**customersRead**](#customersread) | **GET** /customers/{id} | |
|[**customersUpdate**](#customersupdate) | **PATCH** /customers/{id} | |

# **customersCreate**
> Customer customersCreate(createCustomer)


### Example

```typescript
import {
    CustomersApi,
    Configuration,
    CreateCustomer
} from './api';

const configuration = new Configuration();
const apiInstance = new CustomersApi(configuration);

let createCustomer: CreateCustomer; //

const { status, data } = await apiInstance.customersCreate(
    createCustomer
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **createCustomer** | **CreateCustomer**|  | |


### Return type

**Customer**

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

# **customersDelete**
> customersDelete()


### Example

```typescript
import {
    CustomersApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new CustomersApi(configuration);

let id: number; // (default to undefined)

const { status, data } = await apiInstance.customersDelete(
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

# **customersList**
> Array<Customer> customersList()


### Example

```typescript
import {
    CustomersApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new CustomersApi(configuration);

const { status, data } = await apiInstance.customersList();
```

### Parameters
This endpoint does not have any parameters.


### Return type

**Array<Customer>**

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

# **customersRead**
> Customer customersRead()


### Example

```typescript
import {
    CustomersApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new CustomersApi(configuration);

let id: number; // (default to undefined)

const { status, data } = await apiInstance.customersRead(
    id
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **id** | [**number**] |  | defaults to undefined|


### Return type

**Customer**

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

# **customersUpdate**
> Customer customersUpdate(updateCustomer)


### Example

```typescript
import {
    CustomersApi,
    Configuration,
    UpdateCustomer
} from './api';

const configuration = new Configuration();
const apiInstance = new CustomersApi(configuration);

let id: number; // (default to undefined)
let updateCustomer: UpdateCustomer; //

const { status, data } = await apiInstance.customersUpdate(
    id,
    updateCustomer
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **updateCustomer** | **UpdateCustomer**|  | |
| **id** | [**number**] |  | defaults to undefined|


### Return type

**Customer**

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

