import { router } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import {
  ArrowRight,
  Check,
  ChevronLeft,
  Lock,
  Mail,
  Package,
  Phone,
  ShoppingBag,
  User,
} from 'lucide-react-native';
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
import type { AccountMode } from '@/types/auth';
import { normalizePhone, validateRegisterForm } from '@/utils/validation';

interface RegisterErrors {
  name?: string;
  email?: string;
  phone?: string;
  password?: string;
  passwordConfirmation?: string;
  termsAccepted?: string;
}

export default function RegisterScreen() {
  const { register } = useAuth();

  const [name, setName] = useState('');
  const [email, setEmail] = useState('');
  const [phone, setPhone] = useState('');
  const [password, setPassword] = useState('');
  const [passwordConfirmation, setPasswordConfirmation] = useState('');
  const [accountMode, setAccountMode] = useState<AccountMode>('renter');
  const [termsAccepted, setTermsAccepted] = useState(false);

  const [fieldErrors, setFieldErrors] = useState<RegisterErrors>({});
  const [banner, setBanner] = useState<{
    type: 'error' | 'info' | 'success';
    title?: string;
    message: string;
  } | null>(null);
  const [submitting, setSubmitting] = useState(false);

  const clearError = (key: keyof RegisterErrors) => {
    if (fieldErrors[key]) {
      setFieldErrors((prev) => ({ ...prev, [key]: undefined }));
    }
  };

  const handleSubmit = async () => {
    setBanner(null);

    const validation = validateRegisterForm({
      name,
      email,
      phone,
      password,
      passwordConfirmation,
      termsAccepted,
    });

    if (!validation.valid) {
      setFieldErrors(validation.errors);
      return;
    }

    setFieldErrors({});
    setSubmitting(true);

    try {
      const createdUser = await register({
        name: name.trim(),
        email: email.trim().toLowerCase(),
        phone: normalizePhone(phone),
        password,
        password_confirmation: passwordConfirmation,
        role: accountMode,
        terms_accepted: termsAccepted,
        device_name: `${Platform.OS}-mobile`,
      });
      if (createdUser.role === 'admin') {
        router.replace('/admin-notice');
      } else {
        router.replace('/home');
      }
    } catch (error) {
      const apiError = error as NormalizedApiError;
      if (apiError.errors) {
        setFieldErrors({
          name: apiError.errors.name?.[0],
          email: apiError.errors.email?.[0],
          phone: apiError.errors.phone?.[0],
          password: apiError.errors.password?.[0],
          passwordConfirmation: apiError.errors.password_confirmation?.[0],
          termsAccepted: apiError.errors.terms_accepted?.[0],
        });
      }

      setBanner({
        type: apiError.isEndpointMissing ? 'info' : 'error',
        title: apiError.isEndpointMissing ? 'Phase 2 API Pending' : 'Registration failed',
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
          keyboardShouldPersistTaps="handled"
          showsVerticalScrollIndicator={false}>
          <View style={styles.innerContainer}>
            {/* Top Back Bar */}
            <View style={styles.topBar}>
              <Pressable
                onPress={() => router.back()}
                accessibilityRole="button"
                accessibilityLabel="Back to Sign In"
                style={({ pressed }) => [styles.backButton, pressed && styles.backPressed]}>
                <ChevronLeft size={18} color={UnoPalette.dark} />
                <Text style={styles.backText}>Back</Text>
              </Pressable>

              <UnoLogo variant="horizontal" theme="light" size="xs" showTagline={false} />
            </View>

            {/* Title */}
            <View style={styles.titleBlock}>
              <Text style={styles.heading}>Create U.N.O Account</Text>
              <Text style={styles.subheading}>
                One account lets you rent everyday items and earn from belongings you own.
              </Text>
            </View>

            {/* Form Container */}
            <View style={[styles.formCard, Elevation.subtle]}>
              {banner ? (
                <StatusBanner
                  type={banner.type}
                  title={banner.title}
                  message={banner.message}
                />
              ) : null}

              {/* Account Mode Choice */}
              <View style={styles.modeSection}>
                <Text style={styles.sectionLabel}>Primary Account Mode</Text>
                <View style={styles.modeRow}>
                  <Pressable
                    onPress={() => setAccountMode('renter')}
                    accessibilityRole="radio"
                    accessibilityState={{ selected: accountMode === 'renter' }}
                    accessibilityLabel="Renter mode"
                    style={[
                      styles.modeCard,
                      accountMode === 'renter' && styles.modeCardSelected,
                    ]}>
                    <View style={styles.modeCardHeader}>
                      <ShoppingBag
                        size={18}
                        color={UnoPalette.dark}
                      />
                      <View
                        style={[
                          styles.radioOuter,
                          accountMode === 'renter' && styles.radioOuterActive,
                        ]}>
                        {accountMode === 'renter' ? <View style={styles.radioInner} /> : null}
                      </View>
                    </View>
                    <Text style={styles.modeTitle}>Renter</Text>
                    <Text style={styles.modeHint}>Rent items from local owners</Text>
                  </Pressable>

                  <Pressable
                    onPress={() => setAccountMode('owner')}
                    accessibilityRole="radio"
                    accessibilityState={{ selected: accountMode === 'owner' }}
                    accessibilityLabel="Owner and Renter mode"
                    style={[
                      styles.modeCard,
                      accountMode === 'owner' && styles.modeCardSelected,
                    ]}>
                    <View style={styles.modeCardHeader}>
                      <Package
                        size={18}
                        color={UnoPalette.dark}
                      />
                      <View
                        style={[
                          styles.radioOuter,
                          accountMode === 'owner' && styles.radioOuterActive,
                        ]}>
                        {accountMode === 'owner' ? <View style={styles.radioInner} /> : null}
                      </View>
                    </View>
                    <Text style={styles.modeTitle}>Owner + Renter</Text>
                    <Text style={styles.modeHint}>List items & also rent anytime</Text>
                  </Pressable>
                </View>
              </View>

              <UnoInput
                label="Full Name"
                required
                value={name}
                onChangeText={(text) => {
                  setName(text);
                  clearError('name');
                }}
                placeholder="Your full legal name"
                autoComplete="name"
                returnKeyType="next"
                error={fieldErrors.name}
                leftIcon={<User size={18} color={UnoPalette.textSecondary} />}
              />

              <UnoInput
                label="Email Address"
                required
                value={email}
                onChangeText={(text) => {
                  setEmail(text);
                  clearError('email');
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
                label="Phone Number"
                required
                value={phone}
                onChangeText={(text) => {
                  setPhone(text);
                  clearError('phone');
                }}
                placeholder="081234567890"
                keyboardType="phone-pad"
                autoComplete="tel"
                returnKeyType="next"
                error={fieldErrors.phone}
                leftIcon={<Phone size={18} color={UnoPalette.textSecondary} />}
              />

              <UnoInput
                label="Password"
                required
                isPassword
                value={password}
                onChangeText={(text) => {
                  setPassword(text);
                  clearError('password');
                }}
                placeholder="Minimum 8 characters"
                autoCapitalize="none"
                autoComplete="new-password"
                returnKeyType="next"
                error={fieldErrors.password}
                leftIcon={<Lock size={18} color={UnoPalette.textSecondary} />}
              />

              <UnoInput
                label="Confirm Password"
                required
                isPassword
                value={passwordConfirmation}
                onChangeText={(text) => {
                  setPasswordConfirmation(text);
                  clearError('passwordConfirmation');
                }}
                placeholder="Re-enter your password"
                autoCapitalize="none"
                returnKeyType="done"
                error={fieldErrors.passwordConfirmation}
                leftIcon={<Lock size={18} color={UnoPalette.textSecondary} />}
              />

              {/* Terms Checkbox */}
              <View style={styles.termsBlock}>
                <Pressable
                  onPress={() => {
                    setTermsAccepted((prev) => !prev);
                    clearError('termsAccepted');
                  }}
                  accessibilityRole="checkbox"
                  accessibilityState={{ checked: termsAccepted }}
                  accessibilityLabel="Accept U.N.O Rental Terms and Privacy Guidelines"
                  style={styles.termsRow}>
                  <View
                    style={[
                      styles.checkbox,
                      termsAccepted && styles.checkboxChecked,
                      fieldErrors.termsAccepted && !termsAccepted && styles.checkboxError,
                    ]}>
                    {termsAccepted ? <Check size={14} color={UnoPalette.white} strokeWidth={3} /> : null}
                  </View>
                  <Text style={styles.termsText}>
                    I agree to U.N.O rental platform terms, peer-to-peer payment rules, and KTP verification policies.
                  </Text>
                </Pressable>
                {fieldErrors.termsAccepted ? (
                  <Text style={styles.errorText}>{fieldErrors.termsAccepted}</Text>
                ) : null}
              </View>

              <UnoButton
                title="Create U.N.O Account"
                onPress={() => void handleSubmit()}
                loading={submitting}
                variant="primary"
                icon={<ArrowRight size={18} color={UnoPalette.white} />}
                testID="register-submit"
              />
            </View>

            {/* Footer Link */}
            <View style={styles.footerRow}>
              <Text style={styles.footerPrompt}>Already registered?</Text>
              <Pressable
                onPress={() => router.replace('/(auth)/login')}
                accessibilityRole="button"
                style={({ pressed }) => [styles.signInLink, pressed && { opacity: 0.7 }]}>
                <Text style={styles.signInText}>Sign in instead</Text>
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
    paddingTop: 12,
    paddingBottom: 36,
    alignItems: 'center',
  },
  innerContainer: {
    width: '100%',
    maxWidth: MaxContentWidth,
    gap: 18,
  },
  topBar: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  backButton: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
    minHeight: 44,
    paddingHorizontal: 10,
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
  stepTag: {
    fontSize: 11,
    fontWeight: '800',
    letterSpacing: 1.1,
    color: UnoPalette.textSecondary,
  },
  titleBlock: {
    gap: 6,
  },
  heading: {
    fontSize: 26,
    lineHeight: 32,
    fontWeight: '800',
    color: UnoPalette.dark,
    letterSpacing: -0.5,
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
  modeSection: {
    gap: 8,
  },
  sectionLabel: {
    fontSize: 13,
    fontWeight: '700',
    color: UnoPalette.textPrimary,
  },
  modeRow: {
    flexDirection: 'row',
    gap: 10,
  },
  modeCard: {
    flex: 1,
    padding: 12,
    borderRadius: Radius.md,
    borderWidth: 1.5,
    borderColor: UnoPalette.borderLight,
    backgroundColor: UnoPalette.background,
    gap: 6,
  },
  modeCardSelected: {
    borderColor: UnoPalette.wine,
    backgroundColor: UnoPalette.roseSoft,
  },
  modeCardHeader: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  radioOuter: {
    width: 18,
    height: 18,
    borderRadius: 9,
    borderWidth: 1.5,
    borderColor: '#9C9B94',
    alignItems: 'center',
    justifyContent: 'center',
    backgroundColor: UnoPalette.white,
  },
  radioOuterActive: {
    borderColor: UnoPalette.dark,
  },
  radioInner: {
    width: 10,
    height: 10,
    borderRadius: 5,
    backgroundColor: UnoPalette.dark,
  },
  modeTitle: {
    fontSize: 14,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  modeHint: {
    fontSize: 12,
    lineHeight: 16,
    color: UnoPalette.textSecondary,
  },
  termsBlock: {
    gap: 4,
  },
  termsRow: {
    flexDirection: 'row',
    alignItems: 'flex-start',
    gap: 10,
    paddingVertical: 4,
  },
  checkbox: {
    width: 22,
    height: 22,
    borderRadius: Radius.xs,
    borderWidth: 1.5,
    borderColor: UnoPalette.dark,
    backgroundColor: UnoPalette.white,
    alignItems: 'center',
    justifyContent: 'center',
    marginTop: 1,
  },
  checkboxChecked: {
    backgroundColor: UnoPalette.wine,
    borderColor: UnoPalette.winePressed,
  },
  checkboxError: {
    borderColor: UnoPalette.danger,
  },
  termsText: {
    flex: 1,
    fontSize: 13,
    lineHeight: 19,
    color: UnoPalette.textSecondary,
  },
  errorText: {
    fontSize: 12,
    fontWeight: '600',
    color: UnoPalette.danger,
  },
  footerRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 6,
    minHeight: 44,
  },
  footerPrompt: {
    fontSize: 14,
    color: UnoPalette.textSecondary,
  },
  signInLink: {
    minHeight: 44,
    justifyContent: 'center',
    paddingHorizontal: 6,
  },
  signInText: {
    fontSize: 14,
    fontWeight: '800',
    color: UnoPalette.dark,
    textDecorationLine: 'underline',
  },
});
