# ProductionRecordsApi

All URIs are relative to *http://localhost*

|Method | HTTP request | Description|
|------------- | ------------- | -------------|
|[**productionRecordsCreate**](#productionrecordscreate) | **POST** /production-records | |
|[**productionRecordsDelete**](#productionrecordsdelete) | **DELETE** /production-records/{id} | |
|[**productionRecordsList**](#productionrecordslist) | **GET** /production-records | |
|[**productionRecordsRead**](#productionrecordsread) | **GET** /production-records/{id} | |
|[**productionRecordsUpdate**](#productionrecordsupdate) | **PATCH** /production-records/{id} | |

# **productionRecordsCreate**
> ProductionRecord productionRecordsCreate(createProductionRecord)


### Example

```typescript
import {
    ProductionRecordsApi,
    Configuration,
    CreateProductionRecord
} from './api';

const configuration = new Configuration();
const apiInstance = new ProductionRecordsApi(configuration);

let createProductionRecord: CreateProductionRecord; //

const { status, data } = await apiInstance.productionRecordsCreate(
    createProductionRecord
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **createProductionRecord** | **CreateProductionRecord**|  | |


### Return type

**ProductionRecord**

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

# **productionRecordsDelete**
> productionRecordsDelete()


### Example

```typescript
import {
    ProductionRecordsApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new ProductionRecordsApi(configuration);

let id: number; // (default to undefined)

const { status, data } = await apiInstance.productionRecordsDelete(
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

# **productionRecordsList**
> Array<ProductionRecord> productionRecordsList()


### Example

```typescript
import {
    ProductionRecordsApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new ProductionRecordsApi(configuration);

const { status, data } = await apiInstance.productionRecordsList();
```

### Parameters
This endpoint does not have any parameters.


### Return type

**Array<ProductionRecord>**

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

# **productionRecordsRead**
> ProductionRecord productionRecordsRead()


### Example

```typescript
import {
    ProductionRecordsApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new ProductionRecordsApi(configuration);

let id: number; // (default to undefined)

const { status, data } = await apiInstance.productionRecordsRead(
    id
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **id** | [**number**] |  | defaults to undefined|


### Return type

**ProductionRecord**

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

# **productionRecordsUpdate**
> ProductionRecord productionRecordsUpdate(updateProductionRecord)


### Example

```typescript
import {
    ProductionRecordsApi,
    Configuration,
    UpdateProductionRecord
} from './api';

const configuration = new Configuration();
const apiInstance = new ProductionRecordsApi(configuration);

let id: number; // (default to undefined)
let updateProductionRecord: UpdateProductionRecord; //

const { status, data } = await apiInstance.productionRecordsUpdate(
    id,
    updateProductionRecord
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **updateProductionRecord** | **UpdateProductionRecord**|  | |
| **id** | [**number**] |  | defaults to undefined|


### Return type

**ProductionRecord**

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

