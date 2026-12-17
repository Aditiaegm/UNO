import { apiClient } from '@/api/client';
import { AppConfig } from '@/constants/config';
import type { ApiSuccessResponse } from '@/types/api';
import type {
  MapItem,
  MapsConfigResponse,
  MapsListResponse,
  MapsQueryParams,
} from '@/types/marketplace';

export interface UpdateItemLocationPayload {
  latitude: number;
  longitude: number;
  pickup_location: string;
  location_description?: string;
  location_city?: string;
}

function cleanParams(params?: MapsQueryParams) {
  return Object.fromEntries(
    Object.entries(params ?? {}).filter(
      ([, v]) => v !== undefined && v !== null && v !== ''
    )
  );
}

export const mapsApi = {
  config() {
    return apiClient
      .get<MapsConfigResponse>('/maps/config', {
        baseURL: AppConfig.apiRootUrl,
      })
      .then((res) => res.data);
  },

  items(params?: MapsQueryParams) {
    return apiClient
      .get<MapsListResponse>('/maps/items', {
        baseURL: AppConfig.apiRootUrl,
        params: cleanParams(params),
      })
      .then((res) => res.data);
  },

  nearby(params: MapsQueryParams & { latitude: number; longitude: number }) {
    return apiClient
      .get<MapsListResponse>('/maps/items/nearby', {
        baseURL: AppConfig.apiRootUrl,
        params: cleanParams(params),
      })
      .then((res) => res.data);
  },

  detail(idOrSlug: string | number, coords?: { latitude: number; longitude: number }) {
    return apiClient
      .get<ApiSuccessResponse<MapItem>>(`/maps/items/${idOrSlug}`, {
        baseURL: AppConfig.apiRootUrl,
        params: coords,
      })
      .then((res) => res.data);
  },

  updateLocation(itemId: number, payload: UpdateItemLocationPayload) {
    return apiClient
      .put<ApiSuccessResponse<MapItem>>(`/items/${itemId}/location`, payload, {
        baseURL: AppConfig.apiRootUrl,
      })
      .then((res) => res.data);
  },
};
