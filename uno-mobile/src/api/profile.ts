import { apiClient } from '@/api/client';
import type { ApiSuccessResponse } from '@/types/api';
import type { MobileUser } from '@/types/auth';

export const profileApi = {
  show() {
    return apiClient.get<ApiSuccessResponse<MobileUser>>('/profile').then((res) => res.data);
  },

  update(payload: { name: string; phone?: string; city?: string; address?: string; bio?: string }) {
    return apiClient
      .put<ApiSuccessResponse<MobileUser>>('/profile', payload)
      .then((res) => res.data);
  },

  verificationStatus() {
    return apiClient
      .get<ApiSuccessResponse<unknown>>('/verification')
      .then((res) => res.data);
  },
};
