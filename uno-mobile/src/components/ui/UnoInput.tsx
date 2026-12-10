import { Eye, EyeOff } from 'lucide-react-native';
import React, { useState } from 'react';
import {
  Pressable,
  StyleSheet,
  Text,
  TextInput,
  TextInputProps,
  View,
} from 'react-native';

import { UnoPalette } from '@/constants/colors';
import { Radius } from '@/constants/theme';

interface UnoInputProps extends Omit<TextInputProps, 'style'> {
  label: string;
  error?: string;
  helperText?: string;
  leftIcon?: React.ReactNode;
  isPassword?: boolean;
  required?: boolean;
}

export function UnoInput({
  label,
  error,
  helperText,
  leftIcon,
  isPassword = false,
  required = false,
  ...textInputProps
}: UnoInputProps) {
  const [focused, setFocused] = useState(false);
  const [hidden, setHidden] = useState(isPassword);

  const borderColor = error
    ? UnoPalette.danger
    : focused
      ? UnoPalette.dark
      : UnoPalette.borderLight;

  return (
    <View style={styles.fieldGroup}>
      <View style={styles.labelRow}>
        <Text style={styles.label}>{label}</Text>
        {required ? <Text style={styles.requiredMark}>*</Text> : null}
      </View>

      <View
        style={[
          styles.inputBox,
          {
            borderColor,
            backgroundColor: UnoPalette.white,
          },
        ]}>
        {leftIcon ? <View style={styles.leftIcon}>{leftIcon}</View> : null}

        <TextInput
          {...textInputProps}
          secureTextEntry={isPassword ? hidden : false}
          placeholderTextColor={UnoPalette.textMuted}
          accessibilityLabel={label}
          onFocus={(e) => {
            setFocused(true);
            textInputProps.onFocus?.(e);
          }}
          onBlur={(e) => {
            setFocused(false);
            textInputProps.onBlur?.(e);
          }}
          style={[styles.input, leftIcon ? styles.inputWithLeftIcon : null]}
        />

        {isPassword ? (
          <Pressable
            onPress={() => setHidden((prev) => !prev)}
            accessibilityRole="button"
            accessibilityLabel={hidden ? `Show ${label}` : `Hide ${label}`}
            hitSlop={8}
            style={styles.eyeButton}>
            {hidden ? (
              <Eye size={18} color={UnoPalette.textSecondary} />
            ) : (
              <EyeOff size={18} color={UnoPalette.dark} />
            )}
          </Pressable>
        ) : null}
      </View>

      {error ? (
        <Text style={styles.errorText} accessibilityLiveRegion="polite">
          {error}
        </Text>
      ) : helperText ? (
        <Text style={styles.helperText}>{helperText}</Text>
      ) : null}
    </View>
  );
}

const styles = StyleSheet.create({
  fieldGroup: {
    gap: 6,
  },
  labelRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 3,
  },
  label: {
    fontSize: 13,
    fontWeight: '700',
    color: UnoPalette.textPrimary,
    letterSpacing: 0.1,
  },
  requiredMark: {
    fontSize: 13,
    fontWeight: '700',
    color: UnoPalette.danger,
  },
  inputBox: {
    minHeight: 50,
    borderWidth: 1.5,
    borderRadius: Radius.sm,
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 14,
  },
  leftIcon: {
    marginRight: 10,
  },
  input: {
    flex: 1,
    fontSize: 15,
    color: UnoPalette.textPrimary,
    paddingVertical: 12,
  },
  inputWithLeftIcon: {
    paddingLeft: 0,
  },
  eyeButton: {
    minWidth: 44,
    minHeight: 44,
    alignItems: 'flex-end',
    justifyContent: 'center',
  },
  errorText: {
    fontSize: 12,
    fontWeight: '600',
    color: UnoPalette.danger,
  },
  helperText: {
    fontSize: 12,
    color: UnoPalette.textSecondary,
  },
});
