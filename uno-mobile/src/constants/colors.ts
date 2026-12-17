/**
 * U.N.O (Use Not Own) Brand & Editorial Palette
 * Oxblood & Cream Futuristic Editorial Design System.
 */
export const UnoPalette = {
  // Core Brand Identity
  oxblood: '#451C27',
  oxbloodDeep: '#2C1018',
  wine: '#762F3E',
  winePressed: '#5D2330',
  rose: '#C58C83',
  roseSoft: '#F6E8E4',

  dark: '#451C27',
  charcoal: '#292326',
  black: '#292326',
  white: '#FFFFFF',
  background: '#F2EADF',
  surfaceMuted: '#FAF6F0',

  // Typography
  textPrimary: '#292326',
  textSecondary: '#6C6567',
  textMuted: '#8B8587',
  textOnDark: '#FFFFFF',
  textOnWine: '#FFFFFF',

  // Hairlines & Borders
  borderLight: '#E6DCD6',
  borderDark: '#5A2734',
  borderGlass: 'rgba(255, 255, 255, 0.72)',

  // Controlled Frosted Glass Surfaces (used sparingly for docks & sheets)
  glassLight: 'rgba(255, 255, 255, 0.84)',
  glassDark: 'rgba(69, 28, 39, 0.88)',

  // Semantic Status Tokens
  success: '#39866B',
  successSurface: '#E7F5EF',
  warning: '#D49A55',
  warningSurface: '#FFF4E6',
  danger: '#B94A56',
  dangerSurface: '#FDECEE',
  info: '#7189A5',
  infoSurface: '#EDF2F7',
} as const;

export type UnoColorKey = keyof typeof UnoPalette;
