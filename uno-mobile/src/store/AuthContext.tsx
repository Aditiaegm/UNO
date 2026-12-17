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
  sessionNotice: string | null;
  completeOnboarding: () => Promise<void>;
  resetOnboardingForPreview: () => Promise<void>;
  signIn: (payload: LoginPayload) => Promise<MobileUser>;
  register: (payload: RegisterPayload) => Promise<MobileUser>;
  refreshSession: () => Promise<MobileUser | null>;
  signOut: () => Promise<void>;
  switchMode: (mode: AccountMode) => Promise<void>;
}

const AuthContext = createContext<AuthContextValue | undefined>(undefined);

export function AuthProvider({ children }: { children: React.ReactNode }) {
  const [user, setUser] = useState<MobileUser | null>(null);
  const [activeMode, setActiveMode] = useState<AccountMode>('renter');
  const [hasSeenOnboarding, setHasSeenOnboarding] = useState<boolean>(false);
  const [sessionNotice, setSessionNotice] = useState<string | null>(null);
  const [isHydrating, setIsHydrating] = useState<boolean>(true);

  const resolveModeForUser = useCallback(
    (nextUser: MobileUser, preferred?: AccountMode | null): AccountMode => {
      if (preferred === 'owner' && (nextUser.role === 'owner' || nextUser.roles?.includes('owner'))) {
        return 'owner';
      }
      if (preferred === 'renter') {
        return 'renter';
      }
      return nextUser.active_mode ?? (nextUser.role === 'owner' ? 'owner' : 'renter');
    },
    []
  );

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

      if (!storedToken) {
        await mobileStorage.clearUser();
        setUser(null);
        return;
      }

      if (storedUser) {
        setUser(storedUser);
        setActiveMode(resolveModeForUser(storedUser, storedMode));
      }

      try {
        const res = await authApi.me();
        const freshUser = res.data;
        const resolved = resolveModeForUser(freshUser, storedMode);
        await Promise.all([
          mobileStorage.saveUser(freshUser),
          mobileStorage.setActiveMode(resolved),
        ]);
        setUser(freshUser);
        setActiveMode(resolved);
        setSessionNotice(null);
      } catch (err) {
        const apiError = err as NormalizedApiError;
        if (apiError.isUnauthorized || apiError.status === 403) {
          await mobileStorage.clearSession();
          setUser(null);
          setActiveMode('renter');
          setSessionNotice(apiError.message);
        } else if (apiError.isNetworkError && storedUser) {
          setSessionNotice('Offline mode: showing saved session details.');
        }
      }
    } finally {
      setIsHydrating(false);
    }
  }, [resolveModeForUser]);

  useEffect(() => {
    void bootstrapSession();

    const unsubscribe = subscribeUnauthorized(() => {
      setUser(null);
      setActiveMode('renter');
      setSessionNotice('Your session expired. Please sign in again.');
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

  const persistSession = useCallback(
    async (token: string, nextUser: MobileUser): Promise<MobileUser> => {
      const resolvedMode = resolveModeForUser(nextUser);

      await Promise.all([
        mobileStorage.saveAuthToken(token),
        mobileStorage.saveUser(nextUser),
        mobileStorage.setActiveMode(resolvedMode),
      ]);

      setUser(nextUser);
      setActiveMode(resolvedMode);
      setSessionNotice(null);
      return nextUser;
    },
    [resolveModeForUser]
  );

  const signIn = useCallback(
    async (payload: LoginPayload): Promise<MobileUser> => {
      const res = await authApi.login(payload);
      return persistSession(res.data.token, res.data.user);
    },
    [persistSession]
  );

  const register = useCallback(
    async (payload: RegisterPayload): Promise<MobileUser> => {
      const res = await authApi.register(payload);
      return persistSession(res.data.token, res.data.user);
    },
    [persistSession]
  );

  const refreshSession = useCallback(async (): Promise<MobileUser | null> => {
    try {
      const res = await authApi.me();
      const freshUser = res.data;
      const resolved = resolveModeForUser(freshUser, activeMode);
      await mobileStorage.saveUser(freshUser);
      setUser(freshUser);
      setActiveMode(resolved);
      setSessionNotice(null);
      return freshUser;
    } catch {
      return null;
    }
  }, [activeMode, resolveModeForUser]);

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
      setSessionNotice(null);
    }
  }, []);

  const switchMode = useCallback(
    async (mode: AccountMode) => {
      const res = await authApi.switchMode(mode);
      const nextMode = res.data.active_mode;
      await mobileStorage.setActiveMode(nextMode);
      setActiveMode(nextMode);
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
        sessionNotice,
        completeOnboarding,
        resetOnboardingForPreview,
        signIn,
        register,
        refreshSession,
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
