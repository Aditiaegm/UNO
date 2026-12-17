import Constants from 'expo-constants';
import { Platform } from 'react-native';

function resolveDefaultDevApiUrl(): string {
  // Android emulator routes host machine loopback through 10.0.2.2;
  // iOS simulator or web dev can fall back to LAN/localhost dev server ONLY in __DEV__.
  if (!__DEV__) {
    return '';
  }

  const hostUri = Constants.expoConfig?.hostUri;
  if (hostUri) {
    const host = hostUri.split(':')[0];
    if (host) {
      return `http://${host}:8000/api/v1`;
    }
  }

  if (Platform.OS === 'android') {
    return 'http://10.0.2.2:8000/api/v1';
  }

  return 'http://127.0.0.1:8000/api/v1';
}

const rawApiUrl = process.env.EXPO_PUBLIC_API_URL?.trim() || resolveDefaultDevApiUrl();

export const AppConfig = {
  appName: 'U.N.O',
  tagline: 'Instead of buying it, just use it.',
  apiBaseUrl: rawApiUrl.replace(/\/+$/, ''),
  apiRootUrl: rawApiUrl.replace(/\/+$/, '').replace(/\/v1$/, ''),
  webBaseUrl:
    process.env.EXPO_PUBLIC_WEB_URL?.trim().replace(/\/+$/, '') ||
    rawApiUrl.replace(/\/api(\/v1)?$/, ''),
  requestTimeoutMs: 15000,
  environment: process.env.EXPO_PUBLIC_ENV || (__DEV__ ? 'development' : 'production'),
  hasConfiguredApiUrl: Boolean(process.env.EXPO_PUBLIC_API_URL?.trim()),
} as const;
