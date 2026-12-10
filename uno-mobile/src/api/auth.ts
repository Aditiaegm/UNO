import { apiClient } from '@/api/client';
import type { ApiSuccessResponse } from '@/types/api';
import type {
  AccountMode,
  AuthSessionData,
  LoginPayload,
  MobileUser,
  RegisterPayload,
} from '@/types/auth';

/**
 * Auth endpoints target `/api/v1/auth/*` on Laravel Sanctum.
 * Implemented on Laravel backend in Phase 2 without altering existing web routes.
 */
export const authApi = {
  async login(payload: LoginPayload): Promise<ApiSuccessResponse<AuthSessionData>> {
    const { data } = await apiClient.post<ApiSuccessResponse<AuthSessionData>>(
      '/auth/login',
      payload
    );
    return data;
  },

  async register(payload: RegisterPayload): Promise<ApiSuccessResponse<AuthSessionData>> {
    const { data } = await apiClient.post<ApiSuccessResponse<AuthSessionData>>(
      '/auth/register',
      payload
    );
    return data;
  },

  async forgotPassword(email: string): Promise<ApiSuccessResponse<{ sent: boolean }>> {
    const { data } = await apiClient.post<ApiSuccessResponse<{ sent: boolean }>>(
      '/auth/forgot-password',
      { email }
    );
    return data;
  },

  async logout(): Promise<void> {
    await apiClient.post('/auth/logout');
  },

  async me(): Promise<ApiSuccessResponse<MobileUser>> {
    const { data } = await apiClient.get<ApiSuccessResponse<MobileUser>>('/auth/me');
    return data;
  },

  async switchMode(mode: AccountMode): Promise<ApiSuccessResponse<{ active_mode: AccountMode }>> {
    const { data } = await apiClient.post<ApiSuccessResponse<{ active_mode: AccountMode }>>(
      '/switch-mode',
      { mode }
    );
    return data;
  },
};
