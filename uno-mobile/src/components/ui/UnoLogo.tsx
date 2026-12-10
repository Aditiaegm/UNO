import React from 'react';
import { StyleSheet, Text, View } from 'react-native';

import { UnoPalette } from '@/constants/colors';
import { Radius } from '@/constants/theme';

interface UnoLogoProps {
  variant?: 'light' | 'dark';
  size?: 'sm' | 'md' | 'lg';
  showFullName?: boolean;
}

export function UnoLogo({
  variant = 'dark',
  size = 'md',
  showFullName = false,
}: UnoLogoProps) {
  const isLightSurface = variant === 'dark';
  const boxSize = size === 'lg' ? 52 : size === 'sm' ? 32 : 40;
  const fontSize = size === 'lg' ? 28 : size === 'sm' ? 18 : 22;
  const monogramSize = size === 'lg' ? 24 : size === 'sm' ? 14 : 18;

  return (
    <View
      style={styles.row}
      accessible
      accessibilityRole="text"
      accessibilityLabel="U.N.O, Use Not Own">
      <View
        style={[
          styles.badge,
          {
            width: boxSize,
            height: boxSize,
            backgroundColor: UnoPalette.yellow,
            borderColor: isLightSurface ? UnoPalette.dark : UnoPalette.yellow,
          },
        ]}>
        <Text style={[styles.monogram, { fontSize: monogramSize }]}>U</Text>
      </View>

      <View style={styles.textGroup}>
        <Text
          style={[
            styles.wordmark,
            {
              fontSize,
              color: isLightSurface ? UnoPalette.dark : UnoPalette.white,
            },
          ]}>
          U.N.O
        </Text>
        {showFullName ? (
          <Text
            style={[
              styles.subtitle,
              {
                color: isLightSurface ? UnoPalette.textSecondary : '#C7C6BE',
              },
            ]}>
            USE NOT OWN
          </Text>
        ) : null}
      </View>
    </View>
  );
}

const styles = StyleSheet.create({
  row: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 10,
  },
  badge: {
    borderRadius: Radius.sm,
    borderWidth: 1.5,
    alignItems: 'center',
    justifyContent: 'center',
  },
  monogram: {
    fontWeight: '900',
    color: UnoPalette.dark,
    letterSpacing: -0.5,
  },
  textGroup: {
    justifyContent: 'center',
  },
  wordmark: {
    fontWeight: '900',
    letterSpacing: 1.4,
    lineHeight: 28,
  },
  subtitle: {
    fontSize: 10,
    fontWeight: '700',
    letterSpacing: 2.2,
    marginTop: 1,
  },
});
