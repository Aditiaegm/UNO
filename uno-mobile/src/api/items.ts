import { apiClient } from '@/api/client';
import type { ApiSuccessResponse } from '@/types/api';
import type {
  ExploreItemsResponse,
  ItemCondition,
  ItemSortOption,
  MarketplaceCategory,
  MarketplaceItemCard,
  MarketplaceItemDetail,
  RenterHomePayload,
} from '@/types/marketplace';

export interface MarketplaceItemFilters {
  q?: string;
  category?: string;
  city?: string;
  condition?: ItemCondition | '';
  min_price?: number;
  max_price?: number;
  sort?: ItemSortOption;
  page?: number;
  per_page?: number;
}

export const itemsApi = {
  renterHome(city?: string) {
    return apiClient
      .get<ApiSuccessResponse<RenterHomePayload>>('/renter/home', {
        params: city ? { city } : undefined,
      })
      .then((res) => res.data);
  },

  categories() {
    return apiClient
      .get<ApiSuccessResponse<MarketplaceCategory[]>>('/categories')
      .then((res) => res.data);
  },

  list(params?: MarketplaceItemFilters) {
    const cleanParams = Object.fromEntries(
      Object.entries(params ?? {}).filter(
        ([, val]) => val !== undefined && val !== null && val !== ''
      )
    );

    return apiClient
      .get<ExploreItemsResponse>('/items', { params: cleanParams })
      .then((res) => res.data);
  },

  detail(slugOrId: string | number) {
    return apiClient
      .get<
        ApiSuccessResponse<{
          item: MarketplaceItemDetail;
          related_items: MarketplaceItemCard[];
        }>
      >(`/items/${slugOrId}`)
      .then((res) => res.data);
  },
};
