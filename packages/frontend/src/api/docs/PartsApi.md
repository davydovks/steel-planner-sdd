# PartsApi

All URIs are relative to *http://localhost*

|Method | HTTP request | Description|
|------------- | ------------- | -------------|
|[**partsCreate**](#partscreate) | **POST** /parts | |
|[**partsDelete**](#partsdelete) | **DELETE** /parts/{id} | |
|[**partsList**](#partslist) | **GET** /parts | |
|[**partsRead**](#partsread) | **GET** /parts/{id} | |
|[**partsUpdate**](#partsupdate) | **PATCH** /parts/{id} | |

# **partsCreate**
> Part partsCreate(createPart)


### Example

```typescript
import {
    PartsApi,
    Configuration,
    CreatePart
} from './api';

const configuration = new Configuration();
const apiInstance = new PartsApi(configuration);

let createPart: CreatePart; //

const { status, data } = await apiInstance.partsCreate(
    createPart
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **createPart** | **CreatePart**|  | |


### Return type

**Part**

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

# **partsDelete**
> partsDelete()


### Example

```typescript
import {
    PartsApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new PartsApi(configuration);

let id: number; // (default to undefined)

const { status, data } = await apiInstance.partsDelete(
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

# **partsList**
> Array<Part> partsList()


### Example

```typescript
import {
    PartsApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new PartsApi(configuration);

const { status, data } = await apiInstance.partsList();
```

### Parameters
This endpoint does not have any parameters.


### Return type

**Array<Part>**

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

# **partsRead**
> Part partsRead()


### Example

```typescript
import {
    PartsApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new PartsApi(configuration);

let id: number; // (default to undefined)

const { status, data } = await apiInstance.partsRead(
    id
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **id** | [**number**] |  | defaults to undefined|


### Return type

**Part**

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

# **partsUpdate**
> Part partsUpdate(updatePart)


### Example

```typescript
import {
    PartsApi,
    Configuration,
    UpdatePart
} from './api';

const configuration = new Configuration();
const apiInstance = new PartsApi(configuration);

let id: number; // (default to undefined)
let updatePart: UpdatePart; //

const { status, data } = await apiInstance.partsUpdate(
    id,
    updatePart
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **updatePart** | **UpdatePart**|  | |
| **id** | [**number**] |  | defaults to undefined|


### Return type

**Part**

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

