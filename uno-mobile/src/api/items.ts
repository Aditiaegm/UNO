import { apiClient } from '@/api/client';
import type { ApiSuccessResponse } from '@/types/api';

export interface MarketplaceItemFilters {
  q?: string;
  category?: string;
  city?: string;
  condition?: 'new' | 'like_new' | 'good' | 'fair';
  min_price?: number;
  max_price?: number;
  sort?: 'latest' | 'price_low' | 'price_high' | 'popular' | 'highest_rated';
  page?: number;
}

export const itemsApi = {
  list(params?: MarketplaceItemFilters) {
    return apiClient
      .get<ApiSuccessResponse<unknown[]>>('/items', { params })
      .then((res) => res.data);
  },

  categories() {
    return apiClient
      .get<ApiSuccessResponse<unknown[]>>('/categories')
      .then((res) => res.data);
  },

  detail(slugOrId: string | number) {
    return apiClient
      .get<ApiSuccessResponse<unknown>>(`/items/${slugOrId}`)
      .then((res) => res.data);
  },
};
