import { apiClient } from '@/api/client';
import type { ApiSuccessResponse } from '@/types/api';

export interface CreateBookingPayload {
  start_date: string;
  end_date: string;
  notes?: string;
  terms_accepted: boolean;
}

export const bookingsApi = {
  renterList(page = 1) {
    return apiClient
      .get<ApiSuccessResponse<unknown[]>>('/renter/bookings', { params: { page } })
      .then((res) => res.data);
  },

  create(itemId: number, payload: CreateBookingPayload) {
    return apiClient
      .post<ApiSuccessResponse<unknown>>(`/items/${itemId}/bookings`, payload)
      .then((res) => res.data);
  },

  cancel(bookingId: number) {
    return apiClient
      .post<ApiSuccessResponse<unknown>>(`/renter/bookings/${bookingId}/cancel`)
      .then((res) => res.data);
  },
};
