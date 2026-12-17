import {
  AxiosError,
  AxiosInstance,
  create,
  InternalAxiosRequestConfig,
  isAxiosError,
} from 'axios';

import { AppConfig } from '@/constants/config';
import { mobileStorage } from '@/services/storage';
import type { ApiValidationErrors, NormalizedApiError } from '@/types/api';

type UnauthorizedListener = () => void;

const unauthorizedListeners = new Set<UnauthorizedListener>();

export function subscribeUnauthorized(listener: UnauthorizedListener): () => void {
  unauthorizedListeners.add(listener);
  return () => {
    unauthorizedListeners.delete(listener);
  };
}

export const apiClient: AxiosInstance = create({
  baseURL: AppConfig.apiBaseUrl,
  timeout: AppConfig.requestTimeoutMs,
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
  },
});

apiClient.interceptors.request.use(
  async (config: InternalAxiosRequestConfig) => {
    const token = await mobileStorage.getAuthToken();
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => Promise.reject(error)
);

interface LaravelErrorPayload {
  message?: string;
  errors?: ApiValidationErrors;
}

export function normalizeApiError(error: unknown): NormalizedApiError {
  if (isAxiosError(error)) {
    const axiosError = error as AxiosError<LaravelErrorPayload>;
    const status = axiosError.response?.status ?? 0;
    const payload = axiosError.response?.data;

    if (!axiosError.response) {
      return {
        status: 0,
        message: AppConfig.apiBaseUrl
          ? `Cannot reach U.N.O server at ${AppConfig.apiBaseUrl}. Verify your LAN IP or dev tunnel in .env.`
          : 'API URL is not configured for this environment.',
        isNetworkError: true,
        isEndpointMissing: false,
        isUnauthorized: false,
      };
    }

    if (status === 401) {
      return {
        status,
        message: payload?.message || 'Your session has expired. Please sign in again.',
        errors: payload?.errors,
        isNetworkError: false,
        isEndpointMissing: false,
        isUnauthorized: true,
      };
    }

    if (status === 404) {
      return {
        status,
        message:
          payload?.message ||
          'Requested API endpoint is not yet available on the Laravel backend (scheduled in upcoming integration phases).',
        isNetworkError: false,
        isEndpointMissing: true,
        isUnauthorized: false,
      };
    }

    return {
      status,
      message: payload?.message || 'Request could not be completed. Please review your input.',
      errors: payload?.errors,
      isNetworkError: false,
      isEndpointMissing: false,
      isUnauthorized: false,
    };
  }

  return {
    status: 0,
    message: error instanceof Error ? error.message : 'Unexpected error occurred.',
    isNetworkError: false,
    isEndpointMissing: false,
    isUnauthorized: false,
  };
}

apiClient.interceptors.response.use(
  (response) => response,
  async (error) => {
    const normalized = normalizeApiError(error);
    if (normalized.isUnauthorized) {
      await mobileStorage.clearSession();
      unauthorizedListeners.forEach((listener) => listener());
    }
    return Promise.reject(normalized);
  }
);
