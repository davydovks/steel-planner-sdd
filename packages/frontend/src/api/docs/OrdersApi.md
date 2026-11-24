# OrdersApi

All URIs are relative to *http://localhost*

|Method | HTTP request | Description|
|------------- | ------------- | -------------|
|[**ordersCreate**](#orderscreate) | **POST** /orders | |
|[**ordersDelete**](#ordersdelete) | **DELETE** /orders/{id} | |
|[**ordersList**](#orderslist) | **GET** /orders | |
|[**ordersRead**](#ordersread) | **GET** /orders/{id} | |
|[**ordersUpdate**](#ordersupdate) | **PATCH** /orders/{id} | |

# **ordersCreate**
> Order ordersCreate(createOrder)


### Example

```typescript
import {
    OrdersApi,
    Configuration,
    CreateOrder
} from './api';

const configuration = new Configuration();
const apiInstance = new OrdersApi(configuration);

let createOrder: CreateOrder; //

const { status, data } = await apiInstance.ordersCreate(
    createOrder
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **createOrder** | **CreateOrder**|  | |


### Return type

**Order**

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

# **ordersDelete**
> ordersDelete()


### Example

```typescript
import {
    OrdersApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new OrdersApi(configuration);

let id: number; // (default to undefined)

const { status, data } = await apiInstance.ordersDelete(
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

# **ordersList**
> Array<Order> ordersList()


### Example

```typescript
import {
    OrdersApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new OrdersApi(configuration);

const { status, data } = await apiInstance.ordersList();
```

### Parameters
This endpoint does not have any parameters.


### Return type

**Array<Order>**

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

# **ordersRead**
> Order ordersRead()


### Example

```typescript
import {
    OrdersApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new OrdersApi(configuration);

let id: number; // (default to undefined)

const { status, data } = await apiInstance.ordersRead(
    id
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **id** | [**number**] |  | defaults to undefined|


### Return type

**Order**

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

# **ordersUpdate**
> Order ordersUpdate(updateOrder)


### Example

```typescript
import {
    OrdersApi,
    Configuration,
    UpdateOrder
} from './api';

const configuration = new Configuration();
const apiInstance = new OrdersApi(configuration);

let id: number; // (default to undefined)
let updateOrder: UpdateOrder; //

const { status, data } = await apiInstance.ordersUpdate(
    id,
    updateOrder
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **updateOrder** | **UpdateOrder**|  | |
| **id** | [**number**] |  | defaults to undefined|


### Return type

**Order**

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

