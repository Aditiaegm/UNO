import { router } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { Compass, MessageCircle } from 'lucide-react-native';
import React from 'react';
import { StyleSheet, Text, View } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';

import { UnoButton } from '@/components/ui/UnoButton';
import { UnoPalette } from '@/constants/colors';
import { Elevation, Radius } from '@/constants/theme';

export default function RenterChatPlaceholderScreen() {
  return (
    <SafeAreaView style={styles.screen} edges={['top']}>
      <StatusBar style="dark" />
      <View style={styles.header}>
        <Text style={styles.heading}>Messages</Text>
        <Text style={styles.sub}>Item-linked conversations with Owners.</Text>
      </View>

      <View style={styles.body}>
        <View style={[styles.card, Elevation.subtle]}>
          <View style={styles.iconBox}>
            <MessageCircle size={24} color={UnoPalette.dark} />
          </View>
          <Text style={styles.cardTitle}>Owner Messaging Connects in Phase 3</Text>
          <Text style={styles.cardCopy}>
            In-app Owner conversations, item context headers, unread counters, and image attachments are scheduled for Phase 3 integration.
          </Text>
          <UnoButton
            title="Explore Marketplace Items"
            onPress={() => router.push('/(renter)/explore')}
            variant="primary"
            icon={<Compass size={18} color={UnoPalette.white} />}
          />
        </View>
      </View>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  screen: {
    flex: 1,
    backgroundColor: UnoPalette.background,
  },
  header: {
    paddingHorizontal: 20,
    paddingTop: 14,
    paddingBottom: 12,
    gap: 4,
  },
  heading: {
    fontSize: 24,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  sub: {
    fontSize: 13,
    color: UnoPalette.textSecondary,
  },
  body: {
    flex: 1,
    padding: 20,
    justifyContent: 'center',
  },
  card: {
    backgroundColor: UnoPalette.white,
    borderRadius: Radius.lg,
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
    padding: 22,
    gap: 12,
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
  cardTitle: {
    fontSize: 18,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  cardCopy: {
    fontSize: 14,
    lineHeight: 21,
    color: UnoPalette.textSecondary,
    marginBottom: 4,
  },
});
