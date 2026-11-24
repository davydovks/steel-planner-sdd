# QualificationsApi

All URIs are relative to *http://localhost*

|Method | HTTP request | Description|
|------------- | ------------- | -------------|
|[**qualificationsCreate**](#qualificationscreate) | **POST** /qualifications | |
|[**qualificationsDelete**](#qualificationsdelete) | **DELETE** /qualifications/{id} | |
|[**qualificationsList**](#qualificationslist) | **GET** /qualifications | |
|[**qualificationsRead**](#qualificationsread) | **GET** /qualifications/{id} | |
|[**qualificationsUpdate**](#qualificationsupdate) | **PATCH** /qualifications/{id} | |

# **qualificationsCreate**
> Qualification qualificationsCreate(createQualification)


### Example

```typescript
import {
    QualificationsApi,
    Configuration,
    CreateQualification
} from './api';

const configuration = new Configuration();
const apiInstance = new QualificationsApi(configuration);

let createQualification: CreateQualification; //

const { status, data } = await apiInstance.qualificationsCreate(
    createQualification
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **createQualification** | **CreateQualification**|  | |


### Return type

**Qualification**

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

# **qualificationsDelete**
> qualificationsDelete()


### Example

```typescript
import {
    QualificationsApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new QualificationsApi(configuration);

let id: number; // (default to undefined)

const { status, data } = await apiInstance.qualificationsDelete(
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

# **qualificationsList**
> Array<Qualification> qualificationsList()


### Example

```typescript
import {
    QualificationsApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new QualificationsApi(configuration);

const { status, data } = await apiInstance.qualificationsList();
```

### Parameters
This endpoint does not have any parameters.


### Return type

**Array<Qualification>**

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

# **qualificationsRead**
> Qualification qualificationsRead()


### Example

```typescript
import {
    QualificationsApi,
    Configuration
} from './api';

const configuration = new Configuration();
const apiInstance = new QualificationsApi(configuration);

let id: number; // (default to undefined)

const { status, data } = await apiInstance.qualificationsRead(
    id
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **id** | [**number**] |  | defaults to undefined|


### Return type

**Qualification**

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

# **qualificationsUpdate**
> Qualification qualificationsUpdate(updateQualification)


### Example

```typescript
import {
    QualificationsApi,
    Configuration,
    UpdateQualification
} from './api';

const configuration = new Configuration();
const apiInstance = new QualificationsApi(configuration);

let id: number; // (default to undefined)
let updateQualification: UpdateQualification; //

const { status, data } = await apiInstance.qualificationsUpdate(
    id,
    updateQualification
);
```

### Parameters

|Name | Type | Description  | Notes|
|------------- | ------------- | ------------- | -------------|
| **updateQualification** | **UpdateQualification**|  | |
| **id** | [**number**] |  | defaults to undefined|


### Return type

**Qualification**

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

