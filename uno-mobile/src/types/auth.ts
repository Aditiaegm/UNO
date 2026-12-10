export type UserRole = 'renter' | 'owner' | 'admin';
export type AccountMode = 'renter' | 'owner';
export type AccountStatus = 'active' | 'suspended' | 'inactive';
export type KtpVerificationStatus = 'unverified' | 'pending' | 'approved' | 'rejected';

export interface UserProfile {
  id: number;
  user_id: number;
  phone: string | null;
  city: string | null;
  address: string | null;
  bio: string | null;
  avatar_path: string | null;
}

export interface MobileUser {
  id: number;
  name: string;
  email: string;
  role: UserRole;
  active_mode?: AccountMode;
  roles: AccountMode[];
  status: AccountStatus;
  is_verified: boolean;
  ktp_status?: KtpVerificationStatus;
  email_verified_at: string | null;
  profile?: UserProfile | null;
}

export interface LoginPayload {
  email: string;
  password: string;
  device_name?: string;
}

export interface RegisterPayload {
  name: string;
  email: string;
  phone: string;
  password: string;
  password_confirmation: string;
  role: AccountMode;
  terms_accepted: boolean;
  device_name?: string;
}

export interface AuthSessionData {
  token: string;
  token_type?: string;
  user: MobileUser;
}
