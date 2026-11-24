import axios from 'axios';
import {
  AuthApi,
  Configuration,
  CustomerTypesApi,
  CustomersApi,
} from './index';

const TOKEN_KEY = 'steel-planner.token';
const basePath = import.meta.env.VITE_API_BASE_URL ?? '/api';

// Generated APIs build full paths themselves; axios is used only for interceptors.
export const http = axios.create();

http.interceptors.request.use((config) => {
  const token = localStorage.getItem(TOKEN_KEY);
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

http.interceptors.response.use(
  (response) => response,
  (error: unknown) => {
    if (axios.isAxiosError(error) && error.response?.status === 401) {
      localStorage.removeItem(TOKEN_KEY);
    }
    return Promise.reject(error);
  },
);

// Generated APIs accept a custom axios instance; interceptors above provide Bearer auth.
const configuration = new Configuration({ basePath });

export const authApi = new AuthApi(configuration, basePath, http);
export const customersApi = new CustomersApi(configuration, basePath, http);
export const customerTypesApi = new CustomerTypesApi(configuration, basePath, http);

export function saveToken(token: string): void {
  localStorage.setItem(TOKEN_KEY, token);
}

export function clearToken(): void {
  localStorage.removeItem(TOKEN_KEY);
}

export function hasToken(): boolean {
  return localStorage.getItem(TOKEN_KEY) !== null;
}

export { TOKEN_KEY };
