# StructuresApi

All URIs are relative to *http://localhost*

|Method | HTTP request | Description|
|------------- | ------------- | -------------|
|[**structuresCreate**](#structurescreate) | **POST** /structures | |
|[**structuresDelete**](#structuresdelete) | **DELETE** /structures/{id} | |
|[**structuresList**](#structureslist) | **GET** /structures | |
|[**structuresRead**](#structuresread) | **GET** /structures/{id} | |
|[**structuresUpdate**](#structuresupdate) | **PATCH** /structures/{id} | |

# **structuresCreate**
> Structure structuresCreate(createStructure)


### Example

```typescript
import {
    StructuresApi,
    Configuration,
    CreateStructure
} from './api';

const configuration = new Configuration();
const apiInstance = new StructuresApi(configuration);

let createStructure: CreateStructure; //

const { status, data } = await apiInstance.structuresCreate(
    createStructure
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **createStructure** | **CreateStructure**|  | |


### Return type

**Structure**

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

# **structuresDelete**
> structuresDelete()


### Example

```typescript
import {
    StructuresApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new StructuresApi(configuration);

let id: number; // (default to undefined)

const { status, data } = await apiInstance.structuresDelete(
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

# **structuresList**
> Array<Structure> structuresList()


### Example

```typescript
import {
    StructuresApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new StructuresApi(configuration);

const { status, data } = await apiInstance.structuresList();
```

### Parameters
This endpoint does not have any parameters.


### Return type

**Array<Structure>**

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

# **structuresRead**
> Structure structuresRead()


### Example

```typescript
import {
    StructuresApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new StructuresApi(configuration);

let id: number; // (default to undefined)

const { status, data } = await apiInstance.structuresRead(
    id
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **id** | [**number**] |  | defaults to undefined|


### Return type

**Structure**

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

# **structuresUpdate**
> Structure structuresUpdate(updateStructure)


### Example

```typescript
import {
    StructuresApi,
    Configuration,
    UpdateStructure
} from './api';

const configuration = new Configuration();
const apiInstance = new StructuresApi(configuration);

let id: number; // (default to undefined)
let updateStructure: UpdateStructure; //

const { status, data } = await apiInstance.structuresUpdate(
    id,
    updateStructure
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **updateStructure** | **UpdateStructure**|  | |
| **id** | [**number**] |  | defaults to undefined|


### Return type

**Structure**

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

