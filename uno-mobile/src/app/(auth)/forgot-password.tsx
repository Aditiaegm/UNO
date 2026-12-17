import { router } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { ChevronLeft, Mail, Send } from 'lucide-react-native';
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

import { authApi } from '@/api/auth';
import { StatusBanner } from '@/components/ui/StatusBanner';
import { UnoButton } from '@/components/ui/UnoButton';
import { UnoInput } from '@/components/ui/UnoInput';
import { UnoLogo } from '@/components/ui/UnoLogo';
import { UnoPalette } from '@/constants/colors';
import { Elevation, MaxContentWidth, Radius } from '@/constants/theme';
import type { NormalizedApiError } from '@/types/api';
import { isValidEmail } from '@/utils/validation';

export default function ForgotPasswordScreen() {
  const [email, setEmail] = useState('');
  const [error, setError] = useState<string | undefined>(undefined);
  const [banner, setBanner] = useState<{
    type: 'error' | 'info' | 'success';
    title?: string;
    message: string;
  } | null>(null);
  const [submitting, setSubmitting] = useState(false);

  const handleSubmit = async () => {
    setBanner(null);

    if (!email.trim()) {
      setError('Email address is required.');
      return;
    }

    if (!isValidEmail(email)) {
      setError('Enter a valid email address.');
      return;
    }

    setError(undefined);
    setSubmitting(true);

    try {
      await authApi.forgotPassword(email.trim().toLowerCase());
      setBanner({
        type: 'success',
        title: 'Reset Link Sent',
        message: 'Check your email inbox for password reset instructions.',
      });
    } catch (err) {
      const apiError = err as NormalizedApiError;
      setBanner({
        type: apiError.isEndpointMissing ? 'info' : 'error',
        title: apiError.isEndpointMissing ? 'Phase 2 API Pending' : 'Could not send reset link',
        message: apiError.message,
      });
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <SafeAreaView style={styles.screen} edges={['top', 'bottom']}>
      <StatusBar style="dark" />
      <KeyboardAvoidingView
        style={styles.flex}
        behavior={Platform.OS === 'ios' ? 'padding' : 'height'}>
        <ScrollView
          contentContainerStyle={styles.scrollContent}
          keyboardShouldPersistTaps="handled">
          <View style={styles.inner}>
            <View style={styles.topUtilityRow}>
              <Pressable
                onPress={() => router.back()}
                accessibilityRole="button"
                accessibilityLabel="Back to Sign In"
                style={({ pressed }) => [styles.backButton, pressed && styles.backPressed]}>
                <ChevronLeft size={18} color={UnoPalette.dark} />
                <Text style={styles.backText}>Back to Sign In</Text>
              </Pressable>
              <UnoLogo variant="symbol" theme="light" size="xs" />
            </View>

            <View style={styles.titleBlock}>
              <Text style={styles.heading}>Reset Password</Text>
              <Text style={styles.subheading}>
                Enter the email registered with your U.N.O account to request a reset link.
              </Text>
            </View>

            <View style={[styles.formCard, Elevation.subtle]}>
              {banner ? (
                <StatusBanner
                  type={banner.type}
                  title={banner.title}
                  message={banner.message}
                />
              ) : null}

              <UnoInput
                label="Email Address"
                required
                value={email}
                onChangeText={(text) => {
                  setEmail(text);
                  if (error) setError(undefined);
                }}
                placeholder="name@example.com"
                keyboardType="email-address"
                autoCapitalize="none"
                autoCorrect={false}
                error={error}
                leftIcon={<Mail size={18} color={UnoPalette.textSecondary} />}
              />

              <UnoButton
                title="Send Reset Link"
                onPress={() => void handleSubmit()}
                loading={submitting}
                variant="primary"
                icon={<Send size={16} color={UnoPalette.white} />}
                testID="forgot-submit"
              />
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
    paddingTop: 14,
    paddingBottom: 32,
    alignItems: 'center',
  },
  inner: {
    width: '100%',
    maxWidth: MaxContentWidth,
    gap: 20,
  },
  topUtilityRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  backButton: {
    alignSelf: 'flex-start',
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
    minHeight: 44,
    paddingHorizontal: 12,
    borderRadius: Radius.sm,
    backgroundColor: UnoPalette.surfaceMuted,
  },
  backPressed: {
    backgroundColor: '#E1E1DA',
  },
  backText: {
    fontSize: 14,
    fontWeight: '700',
    color: UnoPalette.dark,
  },
  titleBlock: {
    gap: 6,
  },
  heading: {
    fontSize: 26,
    lineHeight: 32,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  subheading: {
    fontSize: 14,
    lineHeight: 21,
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
});
