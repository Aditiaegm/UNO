import React, { useEffect, useId } from 'react';
import { StyleSheet, Text, View, type StyleProp, type ViewStyle } from 'react-native';
import Animated, {
  Easing,
  useAnimatedProps,
  useAnimatedStyle,
  useReducedMotion,
  useSharedValue,
  withRepeat,
  withSequence,
  withTiming,
} from 'react-native-reanimated';
import Svg, { Defs, G, LinearGradient, Path, Rect, Stop } from 'react-native-svg';

export type UnoLogoVariant = 'primary' | 'symbol' | 'horizontal';
export type UnoLogoTheme = 'dark' | 'light' | 'mono-light' | 'mono-dark';
export type UnoLogoSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl';

interface UnoLogoProps {
  variant?: UnoLogoVariant;
  theme?: UnoLogoTheme;
  size?: UnoLogoSize;
  showTagline?: boolean;
  showFullName?: boolean;
  animated?: boolean;
  loading?: boolean;
  style?: StyleProp<ViewStyle>;
}

const ORBIT_PATH =
  'M 6.0 73.5 C 36.0 91.5, 90.0 76.0, 124.0 35.0 C 91.0 78.5, 37.0 94.5, 6.0 73.5 Z';
const BACK_FOLD_PATH =
  'M 71.0 23.5 C 83.5 21.5, 95.0 32.5, 97.5 48.5 C 99.5 62.0, 90.5 72.5, 77.5 72.5 C 68.0 72.5, 60.5 65.5, 56.5 56.5 L 67.5 48.0 C 70.5 55.5, 74.5 59.5, 80.5 59.0 C 85.5 58.5, 87.5 52.0, 84.5 43.5 C 81.5 35.0, 75.0 31.0, 67.0 33.5 Z';
const RIGHT_CUP_PATH =
  'M 56.5 57.0 L 66.5 49.5 C 71.0 58.0, 77.0 62.0, 83.5 60.0 C 91.0 57.8, 96.5 49.5, 98.5 38.5 C 99.0 36.0, 100.8 35.5, 102.0 37.5 C 105.0 43.5, 105.5 52.5, 102.5 60.5 C 98.0 72.0, 86.0 77.0, 74.0 74.5 C 64.5 72.5, 59.5 65.5, 56.5 57.0 Z';
const HERO_U_PATH =
  'M 21.5 24.5 L 38.5 21.0 L 38.5 49.5 C 38.5 57.5, 43.5 58.0, 49.5 49.5 L 61.5 31.0 C 66.5 22.8, 74.5 19.5, 82.0 22.0 C 86.0 23.3, 89.5 26.2, 92.2 31.2 C 87.0 29.8, 80.5 31.2, 74.0 38.0 L 60.0 59.0 C 46.5 78.0, 21.5 73.5, 21.5 49.5 Z';
const STAR_PATH =
  'M 110.0 9.0 C 111.0 17.5, 113.0 19.5, 121.5 20.5 C 113.0 21.5, 111.0 23.5, 110.0 32.0 C 109.0 23.5, 107.0 21.5, 98.5 20.5 C 107.0 19.5, 109.0 17.5, 110.0 9.0 Z';
const TRACE_PATH =
  'M 30 23 L 30 50 C 30 66 44 66 54 51 L 66 32 C 74 22 86 24 91 40 C 95 54 88 67 76 66 C 67 65 62 56 62 56';

const AnimatedPath = Animated.createAnimatedComponent(Path);

function resolveThemeColors(theme: UnoLogoTheme) {
  if (theme === 'mono-light') {
    return {
      wordmark: '#FFFFFF',
      tagline: '#FFFFFF',
      divider: 'rgba(255,255,255,0.45)',
      star: '#FFFFFF',
      orbitStart: '#FFFFFF',
      orbitEnd: '#FFFFFF',
      hero: ['#FFFFFF', '#FFFFFF', '#FFFFFF'],
      fold: ['#FFFFFF', '#FFFFFF'],
      cup: ['#FFFFFF', '#FFFFFF', '#FFFFFF'],
      trace: '#FFFFFF',
    };
  }
  if (theme === 'mono-dark') {
    return {
      wordmark: '#292326',
      tagline: '#292326',
      divider: 'rgba(41,35,38,0.35)',
      star: '#292326',
      orbitStart: '#292326',
      orbitEnd: '#292326',
      hero: ['#292326', '#292326', '#292326'],
      fold: ['#292326', '#292326'],
      cup: ['#292326', '#292326', '#292326'],
      trace: '#292326',
    };
  }
  if (theme === 'dark') {
    return {
      wordmark: '#F2EADF',
      tagline: '#C58C83',
      divider: 'rgba(197,140,131,0.48)',
      star: '#FFFFFF',
      orbitStart: '#C58C83',
      orbitEnd: '#F2EADF',
      hero: ['#FFFFFF', '#F2EADF', '#C58C83'],
      fold: ['#6C2234', '#C58C83'],
      cup: ['#C58C83', '#F2EADF', '#FFFFFF'],
      trace: '#FFFFFF',
    };
  }
  return {
    wordmark: '#451C27',
    tagline: '#762F3E',
    divider: 'rgba(197,140,131,0.55)',
    star: '#762F3E',
    orbitStart: '#C58C83',
    orbitEnd: '#762F3E',
    hero: ['#451C27', '#5E2432', '#923E4E'],
    fold: ['#C58C83', '#762F3E'],
    cup: ['#762F3E', '#5E2432', '#451C27'],
    trace: '#C58C83',
  };
}

export function UnoLogo({
  variant = 'horizontal',
  theme = 'light',
  size = 'md',
  showTagline,
  showFullName,
  animated = false,
  loading = false,
  style,
}: UnoLogoProps) {
  const uid = useId().replace(/[^a-zA-Z0-9]/g, '');
  const reducedMotion = useReducedMotion();
  const palette = resolveThemeColors(theme);
  const displayTagline = showTagline ?? showFullName ?? variant !== 'symbol';

  const scaleFactor =
    size === 'xs'
      ? 0.68
      : size === 'sm'
        ? 0.88
        : size === 'md'
          ? 1.1
          : size === 'lg'
            ? 1.45
            : 1.75;

  const strokeProgress = useSharedValue(animated && !reducedMotion ? 220 : 0);
  const pulseOpacity = useSharedValue(1);

  useEffect(() => {
    if (!animated || reducedMotion) {
      strokeProgress.value = 0;
      pulseOpacity.value = 1;
      return;
    }

    if (loading) {
      strokeProgress.value = 220;
      strokeProgress.value = withRepeat(
        withTiming(0, { duration: 1400, easing: Easing.linear }),
        -1,
        false
      );
      pulseOpacity.value = withRepeat(
        withSequence(
          withTiming(0.84, { duration: 750 }),
          withTiming(1, { duration: 750 })
        ),
        -1,
        true
      );
    } else {
      strokeProgress.value = 220;
      strokeProgress.value = withTiming(0, {
        duration: 900,
        easing: Easing.out(Easing.cubic),
      });
      pulseOpacity.value = withRepeat(
        withSequence(
          withTiming(0.88, { duration: 1800 }),
          withTiming(1, { duration: 1800 })
        ),
        -1,
        true
      );
    }
  }, [animated, loading, pulseOpacity, reducedMotion, strokeProgress]);

  const traceAnimProps = useAnimatedProps(() => ({
    strokeDashoffset: strokeProgress.value,
  }));

  const sparkleAnimStyle = useAnimatedStyle(() => ({
    opacity: pulseOpacity.value,
  }));

  const renderSymbolSvg = (w: number, h: number) => (
    <Svg width={w} height={h} viewBox="0 0 140 100" fill="none">
      <Defs>
        <LinearGradient id={`${uid}hero`} x1="21" y1="22" x2="84" y2="34" gradientUnits="userSpaceOnUse">
          <Stop offset="0%" stopColor={palette.hero[0]} />
          <Stop offset="55%" stopColor={palette.hero[1]} />
          <Stop offset="100%" stopColor={palette.hero[2]} />
        </LinearGradient>
        <LinearGradient id={`${uid}fold`} x1="70" y1="22" x2="88" y2="68" gradientUnits="userSpaceOnUse">
          <Stop offset="0%" stopColor={palette.fold[0]} />
          <Stop offset="100%" stopColor={palette.fold[1]} />
        </LinearGradient>
        <LinearGradient id={`${uid}cup`} x1="58" y1="60" x2="104" y2="40" gradientUnits="userSpaceOnUse">
          <Stop offset="0%" stopColor={palette.cup[0]} />
          <Stop offset="55%" stopColor={palette.cup[1]} />
          <Stop offset="100%" stopColor={palette.cup[2]} />
        </LinearGradient>
        <LinearGradient id={`${uid}orbit`} x1="6" y1="74" x2="124" y2="35" gradientUnits="userSpaceOnUse">
          <Stop offset="0%" stopColor={palette.orbitStart} stopOpacity="0.48" />
          <Stop offset="50%" stopColor={palette.orbitEnd} stopOpacity="0.96" />
          <Stop offset="100%" stopColor={palette.orbitStart} stopOpacity="0.78" />
        </LinearGradient>
      </Defs>
      <Path d={ORBIT_PATH} fill={`url(#${uid}orbit)`} />
      <Path d={BACK_FOLD_PATH} fill={`url(#${uid}fold)`} />
      <Path d={RIGHT_CUP_PATH} fill={`url(#${uid}cup)`} />
      <Path d={HERO_U_PATH} fill={`url(#${uid}hero)`} />
      {animated ? (
        <AnimatedPath
          d={TRACE_PATH}
          stroke={palette.trace}
          strokeWidth={2.2}
          strokeLinecap="round"
          strokeOpacity={loading ? 0.65 : 0.45}
          strokeDasharray={loading ? '90 130' : '220'}
          fill="none"
          animatedProps={traceAnimProps}
        />
      ) : null}
      <Path d={STAR_PATH} fill={palette.star} />
    </Svg>
  );

  const renderWordmarkSvg = (w: number, h: number) => (
    <Svg width={w} height={h} viewBox="0 0 128 25" fill="none">
      <G fill={palette.wordmark}>
        <Path d="M 0 0 H 6.5 V 15 C 6.5 17.5 8 18.5 11.5 18.5 H 20.5 C 24 18.5 25.5 17.5 25.5 15 V 0 H 32 V 16 C 32 21.5 28.5 24 21.5 24 H 10.5 C 3.5 24 0 21.5 0 16 Z" />
        <Rect x="37" y="18.5" width="5.5" height="5.5" rx="1.4" />
        <Path d="M 48 0 H 55.5 L 71 16 V 0 H 77.5 V 24 H 70.5 L 54.5 7.5 V 24 H 48 Z" />
        <Rect x="83" y="18.5" width="5.5" height="5.5" rx="1.4" />
        <Path
          fillRule="evenodd"
          d="M 103 0 H 116 C 123 0 126.5 2.5 126.5 8 V 16 C 126.5 21.5 123 24 116 24 H 103 C 96 24 92.5 21.5 92.5 16 V 8 C 92.5 2.5 96 0 103 0 Z M 104 5.5 C 100.5 5.5 99 6.7 99 9 V 15 C 99 17.3 100.5 18.5 104 18.5 H 115 C 118.5 18.5 120 17.3 120 15 V 9 C 120 6.7 118.5 5.5 115 5.5 Z"
        />
      </G>
    </Svg>
  );

  if (variant === 'symbol') {
    const symW = Math.round(44 * scaleFactor);
    const symH = Math.round(32 * scaleFactor);
    return (
      <Animated.View
        accessible
        accessibilityRole="image"
        accessibilityLabel="U.N.O Endless Loop Symbol"
        style={[animated && sparkleAnimStyle, style]}>
        {renderSymbolSvg(symW, symH)}
      </Animated.View>
    );
  }

  if (variant === 'primary') {
    const symW = Math.round(86 * scaleFactor);
    const symH = Math.round(62 * scaleFactor);
    const wordW = Math.round(88 * scaleFactor);
    const wordH = Math.round(17 * scaleFactor);
    const tagSize = Math.max(8, Math.round(7.5 * scaleFactor));

    return (
      <Animated.View
        accessible
        accessibilityRole="text"
        accessibilityLabel="U.N.O, Use Not Own"
        style={[styles.primaryCol, animated && sparkleAnimStyle, style]}>
        {renderSymbolSvg(symW, symH)}
        <View style={styles.primaryWordGroup}>
          {renderWordmarkSvg(wordW, wordH)}
          {displayTagline ? (
            <Text
              style={[
                styles.tagline,
                {
                  color: palette.tagline,
                  fontSize: tagSize,
                  letterSpacing: Math.max(2.4, 3.2 * scaleFactor),
                },
              ]}>
              USE NOT OWN
            </Text>
          ) : null}
        </View>
      </Animated.View>
    );
  }

  // Horizontal layout
  const symW = Math.round(46 * scaleFactor);
  const symH = Math.round(33 * scaleFactor);
  const wordW = Math.round(74 * scaleFactor);
  const wordH = Math.round(14 * scaleFactor);
  const tagSize = Math.max(7.5, Math.round(6.8 * scaleFactor));

  return (
    <Animated.View
      accessible
      accessibilityRole="text"
      accessibilityLabel="U.N.O, Use Not Own"
      style={[styles.horizontalRow, animated && sparkleAnimStyle, style]}>
      {renderSymbolSvg(symW, symH)}
      <View
        style={[
          styles.divider,
          {
            height: Math.round(symH * 0.78),
            backgroundColor: palette.divider,
          },
        ]}
      />
      <View style={styles.horizontalTextCol}>
        {renderWordmarkSvg(wordW, wordH)}
        {displayTagline ? (
          <Text
            style={[
              styles.taglineLeft,
              {
                color: palette.tagline,
                fontSize: tagSize,
                letterSpacing: Math.max(1.8, 2.4 * scaleFactor),
              },
            ]}>
            USE NOT OWN
          </Text>
        ) : null}
      </View>
    </Animated.View>
  );
}

const styles = StyleSheet.create({
  primaryCol: {
    alignItems: 'center',
    gap: 8,
  },
  primaryWordGroup: {
    alignItems: 'center',
    gap: 5,
  },
  horizontalRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 9,
  },
  divider: {
    width: 1,
  },
  horizontalTextCol: {
    justifyContent: 'center',
    gap: 3,
  },
  tagline: {
    fontWeight: '700',
    textAlign: 'center',
  },
  taglineLeft: {
    fontWeight: '700',
  },
});
