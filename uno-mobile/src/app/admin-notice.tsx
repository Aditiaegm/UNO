import { router } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import * as WebBrowser from 'expo-web-browser';
import { ExternalLink, LogOut, ShieldAlert } from 'lucide-react-native';
import React, { useState } from 'react';
import { StyleSheet, Text, View } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';

import { UnoButton } from '@/components/ui/UnoButton';
import { UnoLogo } from '@/components/ui/UnoLogo';
import { UnoPalette } from '@/constants/colors';
import { AppConfig } from '@/constants/config';
import { Elevation, MaxContentWidth, Radius } from '@/constants/theme';
import { useAuth } from '@/store/AuthContext';

export default function AdminNoticeScreen() {
  const { user, signOut } = useAuth();
  const [signingOut, setSigningOut] = useState(false);

  const handleOpenWebDashboard = async () => {
    const url = `${AppConfig.webBaseUrl || 'http://127.0.0.1:8000'}/admin/dashboard`;
    await WebBrowser.openBrowserAsync(url);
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

  return (
    <SafeAreaView style={styles.screen} edges={['top', 'bottom']}>
      <StatusBar style="dark" />
      <View style={styles.container}>
        <UnoLogo variant="horizontal" theme="light" size="md" showTagline />

        <View style={[styles.card, Elevation.subtle]}>
          <View style={styles.iconBox}>
            <ShieldAlert size={24} color={UnoPalette.dark} />
          </View>

          <Text style={styles.title}>Admin Dashboard Uses Web Portal</Text>
          <Text style={styles.description}>
            {user ? `Signed in as ${user.name} (${user.email}). ` : ''}
            For moderation, KTP verification review, and complaint resolution, U.N.O Admin controls remain exclusive to the web Admin Dashboard.
          </Text>

          <View style={styles.actions}>
            <UnoButton
              title="Open Web Admin Dashboard"
              onPress={() => void handleOpenWebDashboard()}
              variant="primary"
              icon={<ExternalLink size={18} color={UnoPalette.white} />}
            />
            <UnoButton
              title="Sign Out"
              onPress={() => void handleSignOut()}
              loading={signingOut}
              variant="outline"
              icon={<LogOut size={18} color={UnoPalette.dark} />}
            />
          </View>
        </View>
      </View>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  screen: {
    flex: 1,
    backgroundColor: UnoPalette.background,
    justifyContent: 'center',
    paddingHorizontal: 20,
  },
  container: {
    width: '100%',
    maxWidth: MaxContentWidth,
    alignSelf: 'center',
    gap: 24,
  },
  card: {
    backgroundColor: UnoPalette.white,
    borderRadius: Radius.lg,
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
    padding: 22,
    gap: 14,
  },
  iconBox: {
    width: 48,
    height: 48,
    borderRadius: Radius.sm,
    backgroundColor: UnoPalette.roseSoft,
    borderWidth: 1.5,
    borderColor: UnoPalette.rose,
    alignItems: 'center',
    justifyContent: 'center',
  },
  title: {
    fontSize: 22,
    lineHeight: 28,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  description: {
    fontSize: 14,
    lineHeight: 21,
    color: UnoPalette.textSecondary,
  },
  actions: {
    gap: 10,
    marginTop: 6,
  },
});
