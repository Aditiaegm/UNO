import AsyncStorage from '@react-native-async-storage/async-storage';
import * as SecureStore from 'expo-secure-store';
import { Platform } from 'react-native';

import type { AccountMode, MobileUser } from '@/types/auth';

const KEYS = {
  AUTH_TOKEN: 'uno_auth_token_v1',
  USER_CACHE: 'uno_user_cache_v1',
  ONBOARDING_SEEN: 'uno_onboarding_seen_v1',
  ACTIVE_MODE: 'uno_active_mode_v1',
} as const;

const memoryFallback = new Map<string, string>();

async function setSecureItem(key: string, value: string): Promise<void> {
  if (Platform.OS === 'web') {
    memoryFallback.set(key, value);
    return;
  }
  await SecureStore.setItemAsync(key, value);
}

async function getSecureItem(key: string): Promise<string | null> {
  if (Platform.OS === 'web') {
    return memoryFallback.get(key) ?? null;
  }
  return SecureStore.getItemAsync(key);
}

async function deleteSecureItem(key: string): Promise<void> {
  if (Platform.OS === 'web') {
    memoryFallback.delete(key);
    return;
  }
  await SecureStore.deleteItemAsync(key);
}

export const mobileStorage = {
  async saveAuthToken(token: string): Promise<void> {
    await setSecureItem(KEYS.AUTH_TOKEN, token);
  },

  async getAuthToken(): Promise<string | null> {
    return getSecureItem(KEYS.AUTH_TOKEN);
  },

  async clearAuthToken(): Promise<void> {
    await deleteSecureItem(KEYS.AUTH_TOKEN);
  },

  async saveUser(user: MobileUser): Promise<void> {
    await AsyncStorage.setItem(KEYS.USER_CACHE, JSON.stringify(user));
  },

  async getUser(): Promise<MobileUser | null> {
    const raw = await AsyncStorage.getItem(KEYS.USER_CACHE);
    if (!raw) return null;
    try {
      return JSON.parse(raw) as MobileUser;
    } catch {
      return null;
    }
  },

  async clearUser(): Promise<void> {
    await AsyncStorage.removeItem(KEYS.USER_CACHE);
  },

  async setOnboardingSeen(seen: boolean): Promise<void> {
    await AsyncStorage.setItem(KEYS.ONBOARDING_SEEN, seen ? '1' : '0');
  },

  async hasSeenOnboarding(): Promise<boolean> {
    const value = await AsyncStorage.getItem(KEYS.ONBOARDING_SEEN);
    return value === '1';
  },

  async setActiveMode(mode: AccountMode): Promise<void> {
    await AsyncStorage.setItem(KEYS.ACTIVE_MODE, mode);
  },

  async getActiveMode(): Promise<AccountMode | null> {
    const value = await AsyncStorage.getItem(KEYS.ACTIVE_MODE);
    return value === 'owner' || value === 'renter' ? value : null;
  },

  async clearSession(): Promise<void> {
    await Promise.all([
      deleteSecureItem(KEYS.AUTH_TOKEN),
      AsyncStorage.removeItem(KEYS.USER_CACHE),
      AsyncStorage.removeItem(KEYS.ACTIVE_MODE),
    ]);
  },
};
