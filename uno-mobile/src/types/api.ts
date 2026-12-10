export interface ApiMeta {
  current_page?: number;
  last_page?: number;
  per_page?: number;
  total?: number;
}

export interface ApiSuccessResponse<T> {
  success: boolean;
  message?: string;
  data: T;
  meta?: ApiMeta;
}

export interface ApiValidationErrors {
  [field: string]: string[];
}

export interface NormalizedApiError {
  status: number;
  message: string;
  errors?: ApiValidationErrors;
  isNetworkError: boolean;
  isEndpointMissing: boolean;
  isUnauthorized: boolean;
}
