/**
 * U.N.O (Use Not Own) Brand & Editorial Palette
 * Kept minimal and high-contrast per U.N.O design direction.
 */
export const UnoPalette = {
  // Core Brand Identity
  yellow: '#F5E642',
  yellowPressed: '#E6D62E',
  yellowSoft: '#FBF7C4',

  dark: '#1F1F1F',
  black: '#141414',
  white: '#FFFFFF',
  background: '#F8F8F5',
  surfaceMuted: '#EFEFEA',

  // Typography
  textPrimary: '#222222',
  textSecondary: '#777777',
  textMuted: '#8F8F89',
  textOnDark: '#FFFFFF',
  textOnYellow: '#1F1F1F',

  // Hairlines & Borders
  borderLight: '#E5E4DE',
  borderDark: '#2F2F2F',
  borderGlass: 'rgba(255, 255, 255, 0.72)',

  // Controlled Frosted Glass Surfaces (used sparingly per accent cap)
  glassLight: 'rgba(255, 255, 255, 0.78)',
  glassDark: 'rgba(31, 31, 31, 0.82)',

  // Semantic Status Tokens (functional states only)
  success: '#177A56',
  successSurface: '#E7F5EF',
  warning: '#B57200',
  warningSurface: '#FFF4DC',
  danger: '#C63845',
  dangerSurface: '#FDECEE',
} as const;

export type UnoColorKey = keyof typeof UnoPalette;
