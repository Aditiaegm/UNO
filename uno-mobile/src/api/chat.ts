import { apiClient } from '@/api/client';
import type { ApiSuccessResponse } from '@/types/api';

export const chatApi = {
  conversations() {
    return apiClient
      .get<ApiSuccessResponse<unknown[]>>('/messages')
      .then((res) => res.data);
  },

  startOrShow(itemId: number) {
    return apiClient
      .post<ApiSuccessResponse<unknown>>(`/items/${itemId}/chat`)
      .then((res) => res.data);
  },

  messages(conversationId: number) {
    return apiClient
      .get<ApiSuccessResponse<unknown>>(`/messages/${conversationId}`)
      .then((res) => res.data);
  },
};
