import { AlertCircle, CheckCircle2, Info } from 'lucide-react-native';
import React from 'react';
import { StyleSheet, Text, View } from 'react-native';

import { UnoPalette } from '@/constants/colors';
import { Radius } from '@/constants/theme';

interface StatusBannerProps {
  type: 'error' | 'success' | 'info';
  title?: string;
  message: string;
}

export function StatusBanner({ type, title, message }: StatusBannerProps) {
  const palette =
    type === 'error'
      ? {
          bg: UnoPalette.dangerSurface,
          border: '#F5C2C7',
          ink: UnoPalette.danger,
          Icon: AlertCircle,
        }
      : type === 'success'
        ? {
            bg: UnoPalette.successSurface,
            border: '#B8E3D2',
            ink: UnoPalette.success,
            Icon: CheckCircle2,
          }
        : {
            bg: UnoPalette.roseSoft,
            border: UnoPalette.rose,
            ink: UnoPalette.oxblood,
            Icon: Info,
          };

  const IconComponent = palette.Icon;

  return (
    <View
      accessibilityRole="alert"
      style={[
        styles.container,
        {
          backgroundColor: palette.bg,
          borderColor: palette.border,
        },
      ]}>
      <IconComponent size={18} color={palette.ink} style={styles.icon} />
      <View style={styles.copy}>
        {title ? <Text style={[styles.title, { color: palette.ink }]}>{title}</Text> : null}
        <Text style={[styles.message, { color: UnoPalette.textPrimary }]}>{message}</Text>
      </View>
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    flexDirection: 'row',
    alignItems: 'flex-start',
    gap: 10,
    padding: 12,
    borderRadius: Radius.sm,
    borderWidth: 1,
  },
  icon: {
    marginTop: 2,
  },
  copy: {
    flex: 1,
    gap: 2,
  },
  title: {
    fontSize: 13,
    fontWeight: '700',
  },
  message: {
    fontSize: 13,
    lineHeight: 18,
  },
});
