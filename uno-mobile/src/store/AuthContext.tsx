import React, { createContext, useCallback, useContext, useEffect, useState } from 'react';

import { authApi } from '@/api/auth';
import { subscribeUnauthorized } from '@/api/client';
import { mobileStorage } from '@/services/storage';
import type { NormalizedApiError } from '@/types/api';
import type { AccountMode, LoginPayload, MobileUser, RegisterPayload } from '@/types/auth';

interface AuthContextValue {
  user: MobileUser | null;
  activeMode: AccountMode;
  isHydrating: boolean;
  isAuthenticated: boolean;
  hasSeenOnboarding: boolean;
  completeOnboarding: () => Promise<void>;
  resetOnboardingForPreview: () => Promise<void>;
  signIn: (payload: LoginPayload) => Promise<void>;
  register: (payload: RegisterPayload) => Promise<void>;
  signOut: () => Promise<void>;
  switchMode: (mode: AccountMode) => Promise<void>;
}

const AuthContext = createContext<AuthContextValue | undefined>(undefined);

export function AuthProvider({ children }: { children: React.ReactNode }) {
  const [user, setUser] = useState<MobileUser | null>(null);
  const [activeMode, setActiveMode] = useState<AccountMode>('renter');
  const [hasSeenOnboarding, setHasSeenOnboarding] = useState<boolean>(false);
  const [isHydrating, setIsHydrating] = useState<boolean>(true);

  const bootstrapSession = useCallback(async () => {
    try {
      const [seen, storedToken, storedUser, storedMode] = await Promise.all([
        mobileStorage.hasSeenOnboarding(),
        mobileStorage.getAuthToken(),
        mobileStorage.getUser(),
        mobileStorage.getActiveMode(),
      ]);

      setHasSeenOnboarding(seen);
      if (storedMode) {
        setActiveMode(storedMode);
      }

      if (storedToken && storedUser) {
        setUser(storedUser);
      }
    } finally {
      setIsHydrating(false);
    }
  }, []);

  useEffect(() => {
    void bootstrapSession();

    const unsubscribe = subscribeUnauthorized(() => {
      setUser(null);
      setActiveMode('renter');
    });

    return unsubscribe;
  }, [bootstrapSession]);

  const completeOnboarding = useCallback(async () => {
    await mobileStorage.setOnboardingSeen(true);
    setHasSeenOnboarding(true);
  }, []);

  const resetOnboardingForPreview = useCallback(async () => {
    await mobileStorage.setOnboardingSeen(false);
    setHasSeenOnboarding(false);
  }, []);

  const persistSession = useCallback(async (token: string, nextUser: MobileUser) => {
    const resolvedMode: AccountMode =
      nextUser.active_mode ?? (nextUser.role === 'owner' ? 'owner' : 'renter');

    await Promise.all([
      mobileStorage.saveAuthToken(token),
      mobileStorage.saveUser(nextUser),
      mobileStorage.setActiveMode(resolvedMode),
    ]);

    setUser(nextUser);
    setActiveMode(resolvedMode);
  }, []);

  const signIn = useCallback(
    async (payload: LoginPayload) => {
      const res = await authApi.login(payload);
      await persistSession(res.data.token, res.data.user);
    },
    [persistSession]
  );

  const register = useCallback(
    async (payload: RegisterPayload) => {
      const res = await authApi.register(payload);
      await persistSession(res.data.token, res.data.user);
    },
    [persistSession]
  );

  const signOut = useCallback(async () => {
    try {
      await authApi.logout();
    } catch (error) {
      const normalized = error as NormalizedApiError;
      if (!normalized.isUnauthorized && !normalized.isNetworkError && !normalized.isEndpointMissing) {
        throw error;
      }
    } finally {
      await mobileStorage.clearSession();
      setUser(null);
      setActiveMode('renter');
    }
  }, []);

  const switchMode = useCallback(
    async (mode: AccountMode) => {
      await mobileStorage.setActiveMode(mode);
      setActiveMode(mode);
    },
    []
  );

  return (
    <AuthContext.Provider
      value={{
        user,
        activeMode,
        isHydrating,
        isAuthenticated: Boolean(user),
        hasSeenOnboarding,
        completeOnboarding,
        resetOnboardingForPreview,
        signIn,
        register,
        signOut,
        switchMode,
      }}>
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth(): AuthContextValue {
  const context = useContext(AuthContext);
  if (!context) {
    throw new Error('useAuth must be used inside an AuthProvider');
  }
  return context;
}
