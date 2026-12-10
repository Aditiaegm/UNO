import { Platform } from 'react-native';

import '@/global.css';
import { UnoPalette } from './colors';

export { UnoPalette };

export const Colors = {
  light: {
    text: UnoPalette.textPrimary,
    background: UnoPalette.background,
    surface: UnoPalette.white,
    backgroundElement: UnoPalette.surfaceMuted,
    backgroundSelected: UnoPalette.yellowSoft,
    textSecondary: UnoPalette.textSecondary,
    accent: UnoPalette.yellow,
    inkDark: UnoPalette.dark,
    border: UnoPalette.borderLight,
  },
  // Light-first editorial identity per U.N.O mobile spec;
  // dark scheme maps cleanly so system theme triggers remain readable.
  dark: {
    text: UnoPalette.textPrimary,
    background: UnoPalette.background,
    surface: UnoPalette.white,
    backgroundElement: UnoPalette.surfaceMuted,
    backgroundSelected: UnoPalette.yellowSoft,
    textSecondary: UnoPalette.textSecondary,
    accent: UnoPalette.yellow,
    inkDark: UnoPalette.dark,
    border: UnoPalette.borderLight,
  },
} as const;

export type ThemeColor = keyof typeof Colors.light;

export const Fonts = Platform.select({
  ios: {
    sans: 'System',
    display: 'System',
    serif: 'Georgia',
    rounded: 'System',
    mono: 'Menlo',
  },
  default: {
    sans: 'sans-serif',
    display: 'sans-serif-medium',
    serif: 'serif',
    rounded: 'sans-serif',
    mono: 'monospace',
  },
  web: {
    sans: 'var(--font-display)',
    display: 'var(--font-display)',
    serif: 'var(--font-serif)',
    rounded: 'var(--font-rounded)',
    mono: 'var(--font-mono)',
  },
});

export const Typography = {
  hero: {
    fontSize: 32,
    lineHeight: 38,
    fontWeight: '800' as const,
    letterSpacing: -0.8,
  },
  h1: {
    fontSize: 26,
    lineHeight: 32,
    fontWeight: '700' as const,
    letterSpacing: -0.5,
  },
  h2: {
    fontSize: 20,
    lineHeight: 26,
    fontWeight: '700' as const,
    letterSpacing: -0.3,
  },
  subtitle: {
    fontSize: 16,
    lineHeight: 23,
    fontWeight: '500' as const,
  },
  body: {
    fontSize: 15,
    lineHeight: 22,
    fontWeight: '400' as const,
  },
  label: {
    fontSize: 13,
    lineHeight: 18,
    fontWeight: '600' as const,
    letterSpacing: 0.2,
  },
  caption: {
    fontSize: 12,
    lineHeight: 16,
    fontWeight: '500' as const,
  },
} as const;

export const Spacing = {
  half: 2,
  one: 4,
  two: 8,
  md: 12,
  three: 16,
  lg: 20,
  four: 24,
  five: 32,
  six: 48,
} as const;

/**
 * Deliberate radius hierarchy:
 * - cards & forms: subtle editorial edge (12-16)
 * - buttons: tactile medium radius (12)
 * - small status chips / pills: larger pill only when semantic
 */
export const Radius = {
  xs: 6,
  sm: 10,
  md: 14,
  lg: 18,
  pill: 999,
} as const;

export const Elevation = {
  none: {},
  subtle: Platform.select({
    ios: {
      shadowColor: '#1F1F1F',
      shadowOffset: { width: 0, height: 4 },
      shadowOpacity: 0.06,
      shadowRadius: 12,
    },
    android: {
      elevation: 2,
    },
    default: {},
  }),
  dock: Platform.select({
    ios: {
      shadowColor: '#1F1F1F',
      shadowOffset: { width: 0, height: 10 },
      shadowOpacity: 0.12,
      shadowRadius: 24,
    },
    android: {
      elevation: 6,
    },
    default: {},
  }),
} as const;

export const BottomTabInset = Platform.select({ ios: 50, android: 76 }) ?? 0;
export const MaxContentWidth = 560;
