import React from 'react';
import {
  ActivityIndicator,
  Pressable,
  StyleProp,
  StyleSheet,
  Text,
  View,
  ViewStyle,
} from 'react-native';
import Animated, {
  useAnimatedStyle,
  useReducedMotion,
  useSharedValue,
  withSpring,
} from 'react-native-reanimated';

import { UnoPalette } from '@/constants/colors';
import { Radius } from '@/constants/theme';

type ButtonVariant = 'primary' | 'dark' | 'outline' | 'ghost';

interface UnoButtonProps {
  title: string;
  onPress: () => void;
  variant?: ButtonVariant;
  loading?: boolean;
  disabled?: boolean;
  icon?: React.ReactNode;
  fullWidth?: boolean;
  style?: StyleProp<ViewStyle>;
  accessibilityLabel?: string;
  testID?: string;
}

const AnimatedPressable = Animated.createAnimatedComponent(Pressable);

export function UnoButton({
  title,
  onPress,
  variant = 'primary',
  loading = false,
  disabled = false,
  icon,
  fullWidth = true,
  style,
  accessibilityLabel,
  testID,
}: UnoButtonProps) {
  const scale = useSharedValue(1);
  const reducedMotion = useReducedMotion();
  const isBlocked = disabled || loading;

  const animatedStyle = useAnimatedStyle(() => ({
    transform: [{ scale: scale.value }],
  }));

  const handlePressIn = () => {
    if (isBlocked || reducedMotion) return;
    scale.value = withSpring(0.98, { damping: 18, stiffness: 320 });
  };

  const handlePressOut = () => {
    if (reducedMotion) {
      scale.value = 1;
      return;
    }
    scale.value = withSpring(1, { damping: 18, stiffness: 320 });
  };

  const containerStyle = [
    styles.base,
    fullWidth && styles.fullWidth,
    variant === 'primary' && styles.primary,
    variant === 'dark' && styles.dark,
    variant === 'outline' && styles.outline,
    variant === 'ghost' && styles.ghost,
    isBlocked && styles.disabled,
    style,
  ];

  const textColor =
    variant === 'dark'
      ? UnoPalette.white
      : variant === 'ghost'
        ? UnoPalette.textPrimary
        : UnoPalette.dark;

  return (
    <AnimatedPressable
      testID={testID}
      accessibilityRole="button"
      accessibilityLabel={accessibilityLabel ?? title}
      accessibilityState={{ disabled: isBlocked, busy: loading }}
      disabled={isBlocked}
      onPress={onPress}
      onPressIn={handlePressIn}
      onPressOut={handlePressOut}
      style={({ pressed }) => [
        ...containerStyle,
        pressed && !isBlocked && variant === 'primary' && styles.primaryPressed,
        pressed && !isBlocked && variant === 'outline' && styles.outlinePressed,
        pressed && !isBlocked && variant === 'dark' && styles.darkPressed,
        animatedStyle,
      ]}>
      {loading ? (
        <ActivityIndicator size="small" color={textColor} />
      ) : (
        <View style={styles.contentRow}>
          <Text
            style={[
              styles.label,
              variant === 'ghost' && styles.ghostLabel,
              { color: textColor },
            ]}
            numberOfLines={1}>
            {title}
          </Text>
          {icon ? <View style={styles.iconSlot}>{icon}</View> : null}
        </View>
      )}
    </AnimatedPressable>
  );
}

const styles = StyleSheet.create({
  base: {
    minHeight: 50,
    paddingHorizontal: 20,
    borderRadius: Radius.md,
    alignItems: 'center',
    justifyContent: 'center',
  },
  fullWidth: {
    width: '100%',
  },
  primary: {
    backgroundColor: UnoPalette.yellow,
    borderWidth: 1.5,
    borderColor: UnoPalette.dark,
  },
  primaryPressed: {
    backgroundColor: UnoPalette.yellowPressed,
  },
  dark: {
    backgroundColor: UnoPalette.dark,
    borderWidth: 1.5,
    borderColor: UnoPalette.dark,
  },
  darkPressed: {
    backgroundColor: '#303030',
  },
  outline: {
    backgroundColor: UnoPalette.white,
    borderWidth: 1.5,
    borderColor: UnoPalette.dark,
  },
  outlinePressed: {
    backgroundColor: UnoPalette.surfaceMuted,
  },
  ghost: {
    minHeight: 44,
    paddingHorizontal: 12,
    backgroundColor: 'transparent',
  },
  disabled: {
    opacity: 0.55,
  },
  contentRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
  },
  label: {
    fontSize: 15,
    fontWeight: '700',
    letterSpacing: 0.1,
  },
  ghostLabel: {
    fontSize: 14,
    fontWeight: '600',
  },
  iconSlot: {
    alignItems: 'center',
    justifyContent: 'center',
  },
});
