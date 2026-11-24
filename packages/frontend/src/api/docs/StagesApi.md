# StagesApi

All URIs are relative to *http://localhost*

|Method | HTTP request | Description|
|------------- | ------------- | -------------|
|[**stagesList**](#stageslist) | **GET** /stages | |
|[**stagesRead**](#stagesread) | **GET** /stages/{id} | |

# **stagesList**
> Array<Stage> stagesList()


### Example

```typescript
import {
    StagesApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new StagesApi(configuration);

const { status, data } = await apiInstance.stagesList();
```

### Parameters
This endpoint does not have any parameters.


### Return type

**Array<Stage>**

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

# **stagesRead**
> Stage stagesRead()


### Example

```typescript
import {
    StagesApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new StagesApi(configuration);

let id: number; // (default to undefined)

const { status, data } = await apiInstance.stagesRead(
    id
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **id** | [**number**] |  | defaults to undefined|


### Return type

**Stage**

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

