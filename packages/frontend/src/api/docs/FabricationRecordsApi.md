# FabricationRecordsApi

All URIs are relative to *http://localhost*

|Method | HTTP request | Description|
|------------- | ------------- | -------------|
|[**fabricationRecordsCreate**](#fabricationrecordscreate) | **POST** /fabrication-records | |
|[**fabricationRecordsDelete**](#fabricationrecordsdelete) | **DELETE** /fabrication-records/{id} | |
|[**fabricationRecordsList**](#fabricationrecordslist) | **GET** /fabrication-records | |
|[**fabricationRecordsRead**](#fabricationrecordsread) | **GET** /fabrication-records/{id} | |
|[**fabricationRecordsUpdate**](#fabricationrecordsupdate) | **PATCH** /fabrication-records/{id} | |

# **fabricationRecordsCreate**
> FabricationRecord fabricationRecordsCreate(createFabricationRecord)


### Example

```typescript
import {
    FabricationRecordsApi,
    Configuration,
    CreateFabricationRecord
} from './api';

const configuration = new Configuration();
const apiInstance = new FabricationRecordsApi(configuration);

let createFabricationRecord: CreateFabricationRecord; //

const { status, data } = await apiInstance.fabricationRecordsCreate(
    createFabricationRecord
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **createFabricationRecord** | **CreateFabricationRecord**|  | |


### Return type

**FabricationRecord**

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

# **fabricationRecordsDelete**
> fabricationRecordsDelete()


### Example

```typescript
import {
    FabricationRecordsApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new FabricationRecordsApi(configuration);

let id: number; // (default to undefined)

const { status, data } = await apiInstance.fabricationRecordsDelete(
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

# **fabricationRecordsList**
> Array<FabricationRecord> fabricationRecordsList()


### Example

```typescript
import {
    FabricationRecordsApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new FabricationRecordsApi(configuration);

const { status, data } = await apiInstance.fabricationRecordsList();
```

### Parameters
This endpoint does not have any parameters.


### Return type

**Array<FabricationRecord>**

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

# **fabricationRecordsRead**
> FabricationRecord fabricationRecordsRead()


### Example

```typescript
import {
    FabricationRecordsApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new FabricationRecordsApi(configuration);

let id: number; // (default to undefined)

const { status, data } = await apiInstance.fabricationRecordsRead(
    id
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **id** | [**number**] |  | defaults to undefined|


### Return type

**FabricationRecord**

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

# **fabricationRecordsUpdate**
> FabricationRecord fabricationRecordsUpdate(updateFabricationRecord)


### Example

```typescript
import {
    FabricationRecordsApi,
    Configuration,
    UpdateFabricationRecord
} from './api';

const configuration = new Configuration();
const apiInstance = new FabricationRecordsApi(configuration);

let id: number; // (default to undefined)
let updateFabricationRecord: UpdateFabricationRecord; //

const { status, data } = await apiInstance.fabricationRecordsUpdate(
    id,
    updateFabricationRecord
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **updateFabricationRecord** | **UpdateFabricationRecord**|  | |
| **id** | [**number**] |  | defaults to undefined|


### Return type

**FabricationRecord**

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

