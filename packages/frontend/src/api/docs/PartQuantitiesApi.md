# PartQuantitiesApi

All URIs are relative to *http://localhost*

|Method | HTTP request | Description|
|------------- | ------------- | -------------|
|[**partQuantitiesCreate**](#partquantitiescreate) | **POST** /part-quantities | |
|[**partQuantitiesDelete**](#partquantitiesdelete) | **DELETE** /part-quantities/{id} | |
|[**partQuantitiesList**](#partquantitieslist) | **GET** /part-quantities | |
|[**partQuantitiesRead**](#partquantitiesread) | **GET** /part-quantities/{id} | |
|[**partQuantitiesUpdate**](#partquantitiesupdate) | **PATCH** /part-quantities/{id} | |

# **partQuantitiesCreate**
> PartQuantity partQuantitiesCreate(createPartQuantity)


### Example

```typescript
import {
    PartQuantitiesApi,
    Configuration,
    CreatePartQuantity
} from './api';

const configuration = new Configuration();
const apiInstance = new PartQuantitiesApi(configuration);

let createPartQuantity: CreatePartQuantity; //

const { status, data } = await apiInstance.partQuantitiesCreate(
    createPartQuantity
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **createPartQuantity** | **CreatePartQuantity**|  | |


### Return type

**PartQuantity**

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

# **partQuantitiesDelete**
> partQuantitiesDelete()


### Example

```typescript
import {
    PartQuantitiesApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new PartQuantitiesApi(configuration);

let id: number; // (default to undefined)

const { status, data } = await apiInstance.partQuantitiesDelete(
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

# **partQuantitiesList**
> Array<PartQuantity> partQuantitiesList()


### Example

```typescript
import {
    PartQuantitiesApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new PartQuantitiesApi(configuration);

const { status, data } = await apiInstance.partQuantitiesList();
```

### Parameters
This endpoint does not have any parameters.


### Return type

**Array<PartQuantity>**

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

# **partQuantitiesRead**
> PartQuantity partQuantitiesRead()


### Example

```typescript
import {
    PartQuantitiesApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new PartQuantitiesApi(configuration);

let id: number; // (default to undefined)

const { status, data } = await apiInstance.partQuantitiesRead(
    id
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **id** | [**number**] |  | defaults to undefined|


### Return type

**PartQuantity**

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

# **partQuantitiesUpdate**
> PartQuantity partQuantitiesUpdate(updatePartQuantity)


### Example

```typescript
import {
    PartQuantitiesApi,
    Configuration,
    UpdatePartQuantity
} from './api';

const configuration = new Configuration();
const apiInstance = new PartQuantitiesApi(configuration);

let id: number; // (default to undefined)
let updatePartQuantity: UpdatePartQuantity; //

const { status, data } = await apiInstance.partQuantitiesUpdate(
    id,
    updatePartQuantity
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **updatePartQuantity** | **UpdatePartQuantity**|  | |
| **id** | [**number**] |  | defaults to undefined|


### Return type

**PartQuantity**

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

