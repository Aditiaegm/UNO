import { Image, type ImageSource } from 'expo-image';
import { router } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { ArrowRight } from 'lucide-react-native';
import React, { useRef, useState } from 'react';
import {
  Dimensions,
  FlatList,
  NativeScrollEvent,
  NativeSyntheticEvent,
  Pressable,
  StyleSheet,
  Text,
  View,
} from 'react-native';
import Animated, { FadeIn, useReducedMotion } from 'react-native-reanimated';
import { SafeAreaView } from 'react-native-safe-area-context';

import { GlassPanel } from '@/components/ui/GlassPanel';
import { UnoButton } from '@/components/ui/UnoButton';
import { UnoLogo } from '@/components/ui/UnoLogo';
import { UnoPalette } from '@/constants/colors';
import { Radius } from '@/constants/theme';
import { useAuth } from '@/store/AuthContext';

const { width: SCREEN_WIDTH } = Dimensions.get('window');

interface OnboardingSlide {
  id: string;
  eyebrow: string;
  title: string;
  description: string;
  primaryImage: ImageSource;
  secondaryImage: ImageSource;
  primaryCaption: string;
}

const SLIDES: OnboardingSlide[] = [
  {
    id: 'rent',
    eyebrow: '01 / FOR RENTERS',
    title: 'Need Something? Rent It.',
    description:
      'Access cameras, laptops, tools, and outdoor equipment for the exact days you need them without paying retail ownership costs.',
    primaryImage: require('@/assets/images/products/camera.jpg'),
    secondaryImage: require('@/assets/images/products/headphones.jpg'),
    primaryCaption: 'Electronics & Creator Gear',
  },
  {
    id: 'earn',
    eyebrow: '02 / FOR OWNERS',
    title: 'Have Something? Earn From It.',
    description:
      'List belongings sitting idle at home, set daily rental rates, manage calendar availability, and approve trusted renters directly.',
    primaryImage: require('@/assets/images/products/mountain-bike.jpg'),
    secondaryImage: require('@/assets/images/products/laptop.jpg'),
    primaryCaption: 'Daily Listings, Protected Rules',
  },
  {
    id: 'platform',
    eyebrow: '03 / ONE ACCOUNT',
    title: 'One Platform. More Possibilities.',
    description:
      'Switch cleanly between Renter Mode and Owner Mode from one KTP-verified account with built-in chat and booking tracking.',
    primaryImage: require('@/assets/images/products/camping-tent.jpg'),
    secondaryImage: require('@/assets/images/products/projector.jpg'),
    primaryCaption: 'Verified Community Marketplace',
  },
];

export default function OnboardingScreen() {
  const { completeOnboarding } = useAuth();
  const reducedMotion = useReducedMotion();
  const listRef = useRef<FlatList<OnboardingSlide>>(null);
  const [activeIndex, setActiveIndex] = useState(0);

  const isLastSlide = activeIndex === SLIDES.length - 1;
  const activeSlide = SLIDES[activeIndex];

  const handleFinishOnboarding = async () => {
    await completeOnboarding();
    router.replace('/(auth)/login');
  };

  const handleNext = () => {
    if (isLastSlide) {
      void handleFinishOnboarding();
      return;
    }

    const nextIndex = activeIndex + 1;
    listRef.current?.scrollToIndex({ index: nextIndex, animated: !reducedMotion });
    setActiveIndex(nextIndex);
  };

  const handleScrollEnd = (event: NativeSyntheticEvent<NativeScrollEvent>) => {
    const offsetX = event.nativeEvent.contentOffset.x;
    const index = Math.round(offsetX / SCREEN_WIDTH);
    if (index >= 0 && index < SLIDES.length && index !== activeIndex) {
      setActiveIndex(index);
    }
  };

  return (
    <SafeAreaView style={styles.screen} edges={['top', 'bottom']}>
      <StatusBar style="dark" />

      {/* Top Navigation Row */}
      <View style={styles.topBar}>
        <UnoLogo variant="horizontal" theme="light" size="sm" showTagline={false} animated />

        <Pressable
          onPress={() => void handleFinishOnboarding()}
          accessibilityRole="button"
          accessibilityLabel="Skip onboarding"
          style={({ pressed }) => [styles.skipButton, pressed && styles.skipPressed]}>
          <Text style={styles.skipText}>Skip</Text>
        </Pressable>
      </View>

      {/* Editorial Product Photo Carousel */}
      <FlatList
        ref={listRef}
        data={SLIDES}
        keyExtractor={(item) => item.id}
        horizontal
        pagingEnabled
        showsHorizontalScrollIndicator={false}
        bounces={false}
        onMomentumScrollEnd={handleScrollEnd}
        getItemLayout={(_, index) => ({
          length: SCREEN_WIDTH,
          offset: SCREEN_WIDTH * index,
          index,
        })}
        renderItem={({ item }) => (
          <View style={styles.slideStage}>
            <View style={styles.visualComposition}>
              <View style={styles.primaryPhotoFrame}>
                <Image
                  source={item.primaryImage}
                  style={styles.primaryPhoto}
                  contentFit="cover"
                  transition={200}
                  accessibilityLabel={item.primaryCaption}
                />
                <View style={styles.captionStrip}>
                  <View style={styles.captionDot} />
                  <Text style={styles.captionText}>{item.primaryCaption}</Text>
                </View>
              </View>

              <View style={styles.secondaryPhotoFrame}>
                <Image
                  source={item.secondaryImage}
                  style={styles.secondaryPhoto}
                  contentFit="cover"
                  transition={200}
                  accessibilityLabel={item.title}
                />
              </View>
            </View>
          </View>
        )}
      />

      {/* Focused Frosted Glass Bottom Dock */}
      <View style={styles.dockWrapper}>
        <GlassPanel contentStyle={styles.dockContent} intensity={46}>
          <Animated.View
            key={activeSlide.id}
            entering={reducedMotion ? undefined : FadeIn.duration(220)}
            style={styles.copyStack}>
            <View style={styles.indicatorRow}>
              <Text style={styles.eyebrow}>{activeSlide.eyebrow}</Text>
              <View style={styles.dotsRow}>
                {SLIDES.map((slide, idx) => {
                  const active = idx === activeIndex;
                  return (
                    <Pressable
                      key={slide.id}
                      accessibilityRole="button"
                      accessibilityLabel={`Go to slide ${idx + 1}`}
                      onPress={() => {
                        listRef.current?.scrollToIndex({ index: idx, animated: !reducedMotion });
                        setActiveIndex(idx);
                      }}
                      hitSlop={8}
                      style={[
                        styles.dot,
                        active ? styles.dotActive : styles.dotInactive,
                      ]}
                    />
                  );
                })}
              </View>
            </View>

            <Text style={styles.title}>{activeSlide.title}</Text>
            <Text style={styles.description}>{activeSlide.description}</Text>
          </Animated.View>

          <View style={styles.actionsRow}>
            {isLastSlide ? (
              <UnoButton
                title="Start Renting on U.N.O"
                onPress={handleNext}
                variant="primary"
                icon={<ArrowRight size={18} color={UnoPalette.white} />}
                accessibilityLabel="Start Renting on U.N.O"
                testID="onboarding-get-started"
              />
            ) : (
              <UnoButton
                title="Next"
                onPress={handleNext}
                variant="primary"
                icon={<ArrowRight size={18} color={UnoPalette.white} />}
                accessibilityLabel="Next onboarding slide"
                testID="onboarding-next"
              />
            )}
          </View>
        </GlassPanel>
      </View>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  screen: {
    flex: 1,
    backgroundColor: UnoPalette.background,
  },
  topBar: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingHorizontal: 20,
    paddingTop: 8,
    paddingBottom: 12,
  },
  skipButton: {
    minWidth: 56,
    minHeight: 44,
    paddingHorizontal: 14,
    borderRadius: Radius.sm,
    backgroundColor: UnoPalette.surfaceMuted,
    alignItems: 'center',
    justifyContent: 'center',
  },
  skipPressed: {
    backgroundColor: '#E1E1DA',
  },
  skipText: {
    fontSize: 14,
    fontWeight: '700',
    color: UnoPalette.dark,
  },
  slideStage: {
    width: SCREEN_WIDTH,
    paddingHorizontal: 20,
    paddingTop: 6,
    paddingBottom: 14,
    justifyContent: 'center',
  },
  visualComposition: {
    flex: 1,
    position: 'relative',
    justifyContent: 'center',
  },
  primaryPhotoFrame: {
    flex: 1,
    borderRadius: Radius.lg,
    overflow: 'hidden',
    backgroundColor: UnoPalette.dark,
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
  },
  primaryPhoto: {
    width: '100%',
    height: '100%',
  },
  captionStrip: {
    position: 'absolute',
    left: 14,
    bottom: 14,
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
    backgroundColor: 'rgba(69, 28, 39, 0.88)',
    paddingHorizontal: 12,
    paddingVertical: 7,
    borderRadius: Radius.sm,
  },
  captionDot: {
    width: 8,
    height: 8,
    borderRadius: 4,
    backgroundColor: UnoPalette.rose,
  },
  captionText: {
    color: UnoPalette.white,
    fontSize: 12,
    fontWeight: '700',
    letterSpacing: 0.2,
  },
  secondaryPhotoFrame: {
    position: 'absolute',
    right: 12,
    top: 12,
    width: 96,
    height: 96,
    borderRadius: Radius.md,
    overflow: 'hidden',
    borderWidth: 2,
    borderColor: UnoPalette.white,
    backgroundColor: UnoPalette.white,
  },
  secondaryPhoto: {
    width: '100%',
    height: '100%',
  },
  dockWrapper: {
    paddingHorizontal: 16,
    paddingBottom: 14,
  },
  dockContent: {
    padding: 20,
    gap: 18,
  },
  copyStack: {
    gap: 8,
  },
  indicatorRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    marginBottom: 2,
  },
  eyebrow: {
    fontSize: 11,
    fontWeight: '800',
    letterSpacing: 1.2,
    color: UnoPalette.textSecondary,
  },
  dotsRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
  },
  dot: {
    height: 6,
    borderRadius: Radius.pill,
  },
  dotActive: {
    width: 24,
    backgroundColor: UnoPalette.dark,
  },
  dotInactive: {
    width: 8,
    backgroundColor: '#C8C7BE',
  },
  title: {
    fontSize: 24,
    lineHeight: 30,
    fontWeight: '800',
    color: UnoPalette.dark,
    letterSpacing: -0.5,
  },
  description: {
    fontSize: 14,
    lineHeight: 21,
    color: UnoPalette.textSecondary,
  },
  actionsRow: {
    marginTop: 2,
  },
});
