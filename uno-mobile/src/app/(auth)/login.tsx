import { router } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { ArrowRight, Lock, Mail, RotateCcw } from 'lucide-react-native';
import React, { useState } from 'react';
import {
  KeyboardAvoidingView,
  Platform,
  Pressable,
  ScrollView,
  StyleSheet,
  Text,
  View,
} from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';

import { StatusBanner } from '@/components/ui/StatusBanner';
import { UnoButton } from '@/components/ui/UnoButton';
import { UnoInput } from '@/components/ui/UnoInput';
import { UnoLogo } from '@/components/ui/UnoLogo';
import { UnoPalette } from '@/constants/colors';
import { Elevation, MaxContentWidth, Radius } from '@/constants/theme';
import { useAuth } from '@/store/AuthContext';
import type { NormalizedApiError } from '@/types/api';
import { validateLoginForm } from '@/utils/validation';

export default function LoginScreen() {
  const { signIn, resetOnboardingForPreview, sessionNotice } = useAuth();

  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [fieldErrors, setFieldErrors] = useState<{ email?: string; password?: string }>({});
  const [banner, setBanner] = useState<{
    type: 'error' | 'info' | 'success';
    title?: string;
    message: string;
  } | null>(null);
  const [submitting, setSubmitting] = useState(false);

  const handleSubmit = async () => {
    setBanner(null);
    const result = validateLoginForm({ email, password });

    if (!result.valid) {
      setFieldErrors(result.errors);
      return;
    }

    setFieldErrors({});
    setSubmitting(true);

    try {
      const signedInUser = await signIn({
        email: email.trim().toLowerCase(),
        password,
        device_name: `${Platform.OS}-mobile`,
      });
      if (signedInUser.role === 'admin') {
        router.replace('/admin-notice');
      } else {
        router.replace('/home');
      }
    } catch (error) {
      const apiError = error as NormalizedApiError;
      if (apiError.errors) {
        setFieldErrors({
          email: apiError.errors.email?.[0],
          password: apiError.errors.password?.[0],
        });
      }

      setBanner({
        type: apiError.isEndpointMissing ? 'info' : 'error',
        title: apiError.isEndpointMissing ? 'Phase 2 API Pending' : 'Sign in failed',
        message: apiError.message,
      });
    } finally {
      setSubmitting(false);
    }
  };

  const handleReplayIntro = async () => {
    await resetOnboardingForPreview();
    router.replace('/onboarding');
  };

  return (
    <SafeAreaView style={styles.screen} edges={['top', 'bottom']}>
      <StatusBar style="dark" />
      <KeyboardAvoidingView
        style={styles.flex}
        behavior={Platform.OS === 'ios' ? 'padding' : 'height'}>
        <ScrollView
          contentContainerStyle={styles.scrollContent}
          keyboardShouldPersistTaps="handled"
          showsVerticalScrollIndicator={false}>
          <View style={styles.innerContainer}>
            {/* Top Utility Strip */}
            <View style={styles.headerRow}>
              <UnoLogo variant="horizontal" theme="light" size="sm" showTagline animated />

              <Pressable
                onPress={() => void handleReplayIntro()}
                accessibilityRole="button"
                accessibilityLabel="Replay onboarding intro"
                style={({ pressed }) => [styles.introLink, pressed && styles.introLinkPressed]}>
                <RotateCcw size={14} color={UnoPalette.textSecondary} />
                <Text style={styles.introLinkText}>Intro</Text>
              </Pressable>
            </View>

            {/* Editorial Title Block */}
            <View style={styles.titleBlock}>
              <Text style={styles.heading}>Sign in to U.N.O</Text>
              <Text style={styles.subheading}>
                Use one account for both Renter and Owner modes across mobile and web.
              </Text>
            </View>

            {/* Form Surface */}
            <View style={[styles.formCard, Elevation.subtle]}>
              {banner ? (
                <StatusBanner
                  type={banner.type}
                  title={banner.title}
                  message={banner.message}
                />
              ) : sessionNotice ? (
                <StatusBanner type="info" title="Session notice" message={sessionNotice} />
              ) : null}

              <UnoInput
                label="Email Address"
                required
                value={email}
                onChangeText={(text) => {
                  setEmail(text);
                  if (fieldErrors.email) {
                    setFieldErrors((prev) => ({ ...prev, email: undefined }));
                  }
                }}
                placeholder="name@example.com"
                keyboardType="email-address"
                autoCapitalize="none"
                autoCorrect={false}
                autoComplete="email"
                returnKeyType="next"
                error={fieldErrors.email}
                leftIcon={<Mail size={18} color={UnoPalette.textSecondary} />}
              />

              <UnoInput
                label="Password"
                required
                isPassword
                value={password}
                onChangeText={(text) => {
                  setPassword(text);
                  if (fieldErrors.password) {
                    setFieldErrors((prev) => ({ ...prev, password: undefined }));
                  }
                }}
                placeholder="Enter your password"
                autoCapitalize="none"
                autoComplete="password"
                returnKeyType="done"
                onSubmitEditing={() => void handleSubmit()}
                error={fieldErrors.password}
                leftIcon={<Lock size={18} color={UnoPalette.textSecondary} />}
              />

              <View style={styles.forgotRow}>
                <Pressable
                  onPress={() => router.push('/(auth)/forgot-password')}
                  accessibilityRole="button"
                  accessibilityLabel="Forgot password"
                  style={({ pressed }) => [styles.forgotButton, pressed && { opacity: 0.7 }]}>
                  <Text style={styles.forgotText}>Forgot password?</Text>
                </Pressable>
              </View>

              <UnoButton
                title="Sign In"
                onPress={() => void handleSubmit()}
                loading={submitting}
                variant="primary"
                icon={<ArrowRight size={18} color={UnoPalette.white} />}
                testID="login-submit"
              />
            </View>

            {/* Footer Switch to Register */}
            <View style={styles.footerCard}>
              <Text style={styles.footerText}>New to U.N.O?</Text>
              <Pressable
                onPress={() => router.push('/(auth)/register')}
                accessibilityRole="button"
                accessibilityLabel="Create a new U.N.O account"
                style={({ pressed }) => [styles.registerPill, pressed && styles.registerPillPressed]}>
                <Text style={styles.registerPillText}>Create an account</Text>
              </Pressable>
            </View>
          </View>
        </ScrollView>
      </KeyboardAvoidingView>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  screen: {
    flex: 1,
    backgroundColor: UnoPalette.background,
  },
  flex: {
    flex: 1,
  },
  scrollContent: {
    flexGrow: 1,
    paddingHorizontal: 20,
    paddingTop: 16,
    paddingBottom: 32,
    alignItems: 'center',
  },
  innerContainer: {
    width: '100%',
    maxWidth: MaxContentWidth,
    gap: 22,
  },
  headerRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  introLink: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
    minHeight: 44,
    paddingHorizontal: 12,
    borderRadius: Radius.sm,
    backgroundColor: UnoPalette.surfaceMuted,
  },
  introLinkPressed: {
    backgroundColor: '#E1E1DA',
  },
  introLinkText: {
    fontSize: 13,
    fontWeight: '700',
    color: UnoPalette.textPrimary,
  },
  titleBlock: {
    gap: 6,
    marginTop: 4,
  },
  heading: {
    fontSize: 28,
    lineHeight: 34,
    fontWeight: '800',
    color: UnoPalette.dark,
    letterSpacing: -0.6,
  },
  subheading: {
    fontSize: 15,
    lineHeight: 22,
    color: UnoPalette.textSecondary,
  },
  formCard: {
    backgroundColor: UnoPalette.white,
    borderRadius: Radius.lg,
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
    padding: 20,
    gap: 16,
  },
  forgotRow: {
    alignItems: 'flex-end',
    marginTop: -6,
  },
  forgotButton: {
    minHeight: 44,
    justifyContent: 'center',
    paddingHorizontal: 4,
  },
  forgotText: {
    fontSize: 13,
    fontWeight: '700',
    color: UnoPalette.dark,
    textDecorationLine: 'underline',
  },
  footerCard: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    backgroundColor: UnoPalette.white,
    borderRadius: Radius.md,
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
    paddingHorizontal: 18,
    paddingVertical: 14,
  },
  footerText: {
    fontSize: 14,
    color: UnoPalette.textSecondary,
    fontWeight: '500',
  },
  registerPill: {
    minHeight: 44,
    paddingHorizontal: 14,
    borderRadius: Radius.sm,
    backgroundColor: UnoPalette.dark,
    alignItems: 'center',
    justifyContent: 'center',
  },
  registerPillPressed: {
    backgroundColor: '#333333',
  },
  registerPillText: {
    fontSize: 13,
    fontWeight: '700',
    color: UnoPalette.white,
  },
});
