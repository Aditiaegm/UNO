import { apiClient } from '@/api/client';
import type { ApiSuccessResponse } from '@/types/api';

export const favoritesApi = {
  list() {
    return apiClient
      .get<ApiSuccessResponse<unknown[]>>('/renter/favorites')
      .then((res) => res.data);
  },

  toggle(itemId: number) {
    return apiClient
      .post<ApiSuccessResponse<{ favorited: boolean }>>(`/renter/favorites/${itemId}/toggle`)
      .then((res) => res.data);
  },
};
