import { router } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import {
  LogOut,
  Mail,
  MapPin,
  MessageCircle,
  Phone,
  RefreshCw,
  RotateCcw,
  ShieldAlert,
  ShieldCheck,
} from 'lucide-react-native';
import React, { useState } from 'react';
import { ScrollView, StyleSheet, Text, View } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';

import { StatusBanner } from '@/components/ui/StatusBanner';
import { UnoButton } from '@/components/ui/UnoButton';
import { UnoLogo } from '@/components/ui/UnoLogo';
import { UnoPalette } from '@/constants/colors';
import { Elevation, Radius } from '@/constants/theme';
import { useAuth } from '@/store/AuthContext';

export default function RenterProfileScreen() {
  const { user, activeMode, refreshSession, signOut, resetOnboardingForPreview } = useAuth();
  const [refreshing, setRefreshing] = useState(false);
  const [signingOut, setSigningOut] = useState(false);
  const [feedback, setFeedback] = useState<string | null>(null);

  const handleRefresh = async () => {
    setRefreshing(true);
    setFeedback(null);
    const updated = await refreshSession();
    setRefreshing(false);
    setFeedback(
      updated
        ? 'Account status synced from Laravel API.'
        : 'Could not sync right now. Check connection to server.'
    );
  };

  const handleSignOut = async () => {
    setSigningOut(true);
    try {
      await signOut();
      router.replace('/(auth)/login');
    } finally {
      setSigningOut(false);
    }
  };

  const handleReplayOnboarding = async () => {
    await resetOnboardingForPreview();
    router.replace('/onboarding');
  };

  const initials = (user?.name || 'U')
    .split(' ')
    .filter(Boolean)
    .slice(0, 2)
    .map((part) => part[0]?.toUpperCase() ?? '')
    .join('');

  return (
    <SafeAreaView style={styles.screen} edges={['top']}>
      <StatusBar style="dark" />
      <ScrollView contentContainerStyle={styles.content} showsVerticalScrollIndicator={false}>
        <View style={styles.profileTopBar}>
          <Text style={styles.heading}>Profile & Account</Text>
          <UnoLogo variant="symbol" theme="light" size="xs" />
        </View>

        {feedback ? <StatusBanner type="info" message={feedback} /> : null}

        {/* Identity Summary */}
        <View style={[styles.card, Elevation.subtle]}>
          <View style={styles.profileHeader}>
            <View style={styles.avatar}>
              <Text style={styles.avatarText}>{initials || 'U'}</Text>
            </View>
            <View style={styles.profileMeta}>
              <Text style={styles.userName}>{user?.name || 'Guest'}</Text>
              <Text style={styles.modeTag}>
                Role: {user?.role?.toUpperCase()} / Mode: {activeMode.toUpperCase()}
              </Text>
            </View>
          </View>

          <View style={styles.infoList}>
            <View style={styles.infoRow}>
              <Mail size={16} color={UnoPalette.textSecondary} />
              <Text style={styles.infoText}>{user?.email || '-'}</Text>
            </View>
            <View style={styles.infoRow}>
              <Phone size={16} color={UnoPalette.textSecondary} />
              <Text style={styles.infoText}>{user?.profile?.phone || 'Phone not set'}</Text>
            </View>
            <View style={styles.infoRow}>
              <MapPin size={16} color={UnoPalette.textSecondary} />
              <Text style={styles.infoText}>{user?.profile?.city || 'City not set'}</Text>
            </View>
          </View>
        </View>

        {/* KTP Verification Card */}
        <View style={[styles.card, Elevation.subtle]}>
          <View style={styles.ktpHeader}>
            {user?.is_verified ? (
              <ShieldCheck size={20} color={UnoPalette.success} />
            ) : (
              <ShieldAlert size={20} color={UnoPalette.warning} />
            )}
            <Text style={styles.ktpTitle}>
              KTP Status: {(user?.ktp_status || 'unverified').toUpperCase()}
            </Text>
          </View>
          <Text style={styles.ktpDesc}>
            {user?.is_verified
              ? 'Your identity is verified. You are eligible to submit rental bookings across U.N.O.'
              : 'Renter accounts need Verified KTP approval before submitting rental bookings. KTP submission screens connect in Phase 3.'}
          </Text>
        </View>

        {/* Actions */}
        <View style={styles.actions}>
          <UnoButton
            title="Messages & Owner Chat"
            onPress={() => router.push('/(renter)/chat')}
            variant="primary"
            icon={<MessageCircle size={17} color={UnoPalette.white} />}
          />
          <UnoButton
            title="Sync Session from Server"
            onPress={() => void handleRefresh()}
            loading={refreshing}
            variant="outline"
            icon={<RefreshCw size={17} color={UnoPalette.dark} />}
          />
          <UnoButton
            title="Replay Intro Onboarding"
            onPress={() => void handleReplayOnboarding()}
            variant="outline"
            icon={<RotateCcw size={17} color={UnoPalette.dark} />}
          />
          <UnoButton
            title="Sign Out"
            onPress={() => void handleSignOut()}
            loading={signingOut}
            variant="dark"
            icon={<LogOut size={17} color={UnoPalette.white} />}
          />
        </View>

        <View style={styles.brandFooter}>
          <UnoLogo variant="horizontal" theme="light" size="xs" showTagline />
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  screen: {
    flex: 1,
    backgroundColor: UnoPalette.background,
  },
  content: {
    padding: 20,
    gap: 16,
    paddingBottom: 32,
  },
  heading: {
    fontSize: 24,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  profileTopBar: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  brandFooter: {
    alignItems: 'center',
    paddingTop: 12,
  },
  card: {
    backgroundColor: UnoPalette.white,
    borderRadius: Radius.lg,
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
    padding: 18,
    gap: 14,
  },
  profileHeader: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 14,
  },
  avatar: {
    width: 52,
    height: 52,
    borderRadius: Radius.sm,
    backgroundColor: UnoPalette.oxblood,
    borderWidth: 1.5,
    borderColor: UnoPalette.rose,
    alignItems: 'center',
    justifyContent: 'center',
  },
  avatarText: {
    fontSize: 18,
    fontWeight: '900',
    color: UnoPalette.white,
  },
  profileMeta: {
    flex: 1,
    gap: 3,
  },
  userName: {
    fontSize: 18,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  modeTag: {
    fontSize: 12,
    fontWeight: '700',
    color: UnoPalette.textSecondary,
  },
  infoList: {
    gap: 8,
    paddingTop: 10,
    borderTopWidth: 1,
    borderTopColor: UnoPalette.borderLight,
  },
  infoRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 10,
  },
  infoText: {
    fontSize: 14,
    color: UnoPalette.textPrimary,
  },
  ktpHeader: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
  },
  ktpTitle: {
    fontSize: 15,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  ktpDesc: {
    fontSize: 13,
    lineHeight: 19,
    color: UnoPalette.textSecondary,
  },
  actions: {
    gap: 10,
    marginTop: 6,
  },
});
