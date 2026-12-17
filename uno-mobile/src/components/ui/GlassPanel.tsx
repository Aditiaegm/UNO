import { BlurView } from 'expo-blur';
import React from 'react';
import { Platform, StyleProp, StyleSheet, View, ViewStyle } from 'react-native';

import { UnoPalette } from '@/constants/colors';
import { Elevation, Radius } from '@/constants/theme';

interface GlassPanelProps {
  children: React.ReactNode;
  style?: StyleProp<ViewStyle>;
  contentStyle?: StyleProp<ViewStyle>;
  intensity?: number;
  tone?: 'light' | 'dark';
}

/**
 * Controlled frosted glass container using expo-blur.
 * Reserved strictly as a focal accent surface (e.g., floating docks & action sheets)
 * so surrounding forms and typography remain crisp and readable.
 */
export function GlassPanel({
  children,
  style,
  contentStyle,
  intensity = 42,
  tone = 'light',
}: GlassPanelProps) {
  const isLight = tone === 'light';

  return (
    <View
      style={[
        styles.wrapper,
        Elevation.dock,
        {
          borderColor: isLight ? UnoPalette.borderGlass : 'rgba(255,255,255,0.14)',
          backgroundColor:
            Platform.OS === 'android'
              ? isLight
                ? 'rgba(255, 255, 255, 0.90)'
                : 'rgba(69, 28, 39, 0.92)'
              : isLight
                ? UnoPalette.glassLight
                : UnoPalette.glassDark,
        },
        style,
      ]}>
      <BlurView
        intensity={intensity}
        tint={isLight ? 'light' : 'dark'}
        style={StyleSheet.absoluteFill}
      />
      <View style={[styles.inner, contentStyle]}>{children}</View>
    </View>
  );
}

const styles = StyleSheet.create({
  wrapper: {
    borderRadius: Radius.lg,
    borderWidth: 1,
    overflow: 'hidden',
  },
  inner: {
    position: 'relative',
  },
});
