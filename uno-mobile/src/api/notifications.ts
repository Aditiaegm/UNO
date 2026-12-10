import { apiClient } from '@/api/client';
import type { ApiSuccessResponse } from '@/types/api';

export const notificationsApi = {
  list(page = 1) {
    return apiClient
      .get<ApiSuccessResponse<unknown[]>>('/notifications', { params: { page } })
      .then((res) => res.data);
  },

  markAllRead() {
    return apiClient
      .post<ApiSuccessResponse<{ updated: number }>>('/notifications/mark-read')
      .then((res) => res.data);
  },
};
