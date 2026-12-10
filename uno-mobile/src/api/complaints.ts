import { apiClient } from '@/api/client';
import type { ApiSuccessResponse } from '@/types/api';

export const complaintsApi = {
  list(page = 1) {
    return apiClient
      .get<ApiSuccessResponse<unknown[]>>('/renter/complaints', { params: { page } })
      .then((res) => res.data);
  },
};
