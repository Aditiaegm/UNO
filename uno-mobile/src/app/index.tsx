import { router } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import React, { useEffect, useRef } from 'react';
import { Pressable, StyleSheet, Text, View } from 'react-native';
import Animated, {
  Easing,
  useAnimatedStyle,
  useReducedMotion,
  useSharedValue,
  withDelay,
  withTiming,
} from 'react-native-reanimated';
import { SafeAreaView } from 'react-native-safe-area-context';

import { UnoLogo } from '@/components/ui/UnoLogo';
import { UnoPalette } from '@/constants/colors';
import { Radius } from '@/constants/theme';
import { useAuth } from '@/store/AuthContext';

export default function SplashScreenView() {
  const { isHydrating, isAuthenticated, user, hasSeenOnboarding } = useAuth();
  const reducedMotion = useReducedMotion();
  const hasNavigated = useRef(false);

  const logoOpacity = useSharedValue(reducedMotion ? 1 : 0);
  const logoScale = useSharedValue(reducedMotion ? 1 : 0.92);
  const copyOpacity = useSharedValue(reducedMotion ? 1 : 0);
  const copyTranslateY = useSharedValue(reducedMotion ? 0 : 10);
  const barWidth = useSharedValue(reducedMotion ? 1 : 0);

  useEffect(() => {
    if (reducedMotion) return;

    logoOpacity.value = withTiming(1, { duration: 420, easing: Easing.out(Easing.cubic) });
    logoScale.value = withTiming(1, { duration: 460, easing: Easing.out(Easing.cubic) });
    copyOpacity.value = withDelay(220, withTiming(1, { duration: 420 }));
    copyTranslateY.value = withDelay(
      220,
      withTiming(0, { duration: 420, easing: Easing.out(Easing.cubic) })
    );
    barWidth.value = withDelay(
      260,
      withTiming(1, { duration: 850, easing: Easing.inOut(Easing.quad) })
    );
  }, [barWidth, copyOpacity, copyTranslateY, logoOpacity, logoScale, reducedMotion]);

  const navigateNext = () => {
    if (hasNavigated.current || isHydrating) return;
    hasNavigated.current = true;

    if (isAuthenticated && user) {
      if (user.role === 'admin') {
        router.replace('/admin-notice');
      } else {
        router.replace('/home');
      }
      return;
    }

    if (hasSeenOnboarding) {
      router.replace('/(auth)/login');
    } else {
      router.replace('/onboarding');
    }
  };

  useEffect(() => {
    if (isHydrating) return;

    const timer = setTimeout(() => {
      navigateNext();
    }, reducedMotion ? 350 : 1100);

    return () => clearTimeout(timer);
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [isHydrating, isAuthenticated, user, hasSeenOnboarding, reducedMotion]);

  const logoAnimStyle = useAnimatedStyle(() => ({
    opacity: logoOpacity.value,
    transform: [{ scale: logoScale.value }],
  }));

  const copyAnimStyle = useAnimatedStyle(() => ({
    opacity: copyOpacity.value,
    transform: [{ translateY: copyTranslateY.value }],
  }));

  const barAnimStyle = useAnimatedStyle(() => ({
    width: `${Math.round(barWidth.value * 100)}%`,
  }));

  return (
    <SafeAreaView style={styles.container}>
      <StatusBar style="light" />
      <Pressable
        onPress={navigateNext}
        style={styles.pressArea}
        accessibilityRole="button"
        accessibilityLabel="Continue into U.N.O">
        <View style={styles.centerBlock}>
          <Animated.View style={logoAnimStyle}>
            <UnoLogo variant="primary" theme="dark" size="lg" showTagline animated loading />
          </Animated.View>

          <Animated.View style={[styles.sloganWrap, copyAnimStyle]}>
            <Text style={styles.slogan}>Instead of buying it, just use it.</Text>
            <View style={styles.progressTrack}>
              <Animated.View style={[styles.progressFill, barAnimStyle]} />
            </View>
          </Animated.View>
        </View>

        <View style={styles.footer}>
          <Text style={styles.footerLabel}>PEER-TO-PEER RENTAL MARKETPLACE</Text>
        </View>
      </Pressable>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: UnoPalette.oxblood,
  },
  pressArea: {
    flex: 1,
    justifyContent: 'space-between',
    paddingHorizontal: 28,
    paddingVertical: 32,
  },
  centerBlock: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
    gap: 24,
  },
  sloganWrap: {
    alignItems: 'center',
    gap: 16,
  },
  slogan: {
    color: UnoPalette.white,
    fontSize: 16,
    fontWeight: '500',
    letterSpacing: 0.1,
    textAlign: 'center',
  },
  progressTrack: {
    width: 112,
    height: 3,
    backgroundColor: '#5D2330',
    borderRadius: Radius.pill,
    overflow: 'hidden',
  },
  progressFill: {
    height: '100%',
    backgroundColor: UnoPalette.rose,
    borderRadius: Radius.pill,
  },
  footer: {
    alignItems: 'center',
  },
  footerLabel: {
    color: UnoPalette.rose,
    fontSize: 11,
    fontWeight: '700',
    letterSpacing: 1.8,
  },
});
