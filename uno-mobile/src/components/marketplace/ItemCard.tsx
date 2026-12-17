import { MapPin, Star } from 'lucide-react-native';
import React from 'react';
import { Pressable, StyleSheet, Text, View } from 'react-native';

import { RemoteProductImage } from '@/components/marketplace/RemoteProductImage';
import { UnoPalette } from '@/constants/colors';
import { Elevation, Radius } from '@/constants/theme';
import type { MarketplaceItemCard } from '@/types/marketplace';
import { formatConditionLabel, formatRupiah } from '@/utils/format';

interface ItemCardProps {
  item: MarketplaceItemCard;
  onPress: () => void;
  variant?: 'compact' | 'full';
}

export function ItemCard({ item, onPress, variant = 'full' }: ItemCardProps) {
  const isCompact = variant === 'compact';
  const isAvailable = item.status === 'available';

  return (
    <Pressable
      onPress={onPress}
      accessibilityRole="button"
      accessibilityLabel={`${item.title}, ${formatRupiah(item.price_per_day)} per day`}
      style={({ pressed }) => [
        styles.card,
        Elevation.subtle,
        isCompact ? styles.compactCard : styles.fullCard,
        pressed && styles.pressed,
      ]}>
      <View style={isCompact ? styles.compactMediaWrap : styles.fullMediaWrap}>
        <RemoteProductImage
          imageUrl={item.image_url}
          imagePath={item.image_path}
          accessibilityLabel={item.title}
          style={styles.image}
        />

        <View style={styles.topOverlay}>
          {item.category ? (
            <View style={styles.categoryChip}>
              <Text style={styles.categoryChipText} numberOfLines={1}>
                {item.category.name}
              </Text>
            </View>
          ) : (
            <View />
          )}

          <View
            style={[
              styles.statusChip,
              isAvailable ? styles.statusAvailable : styles.statusUnavailable,
            ]}>
            <View
              style={[
                styles.statusDot,
                { backgroundColor: isAvailable ? UnoPalette.rose : '#A8A8A2' },
              ]}
            />
            <Text
              style={[
                styles.statusText,
                { color: isAvailable ? UnoPalette.white : UnoPalette.dark },
              ]}>
              {isAvailable ? 'Available' : 'Unavailable'}
            </Text>
          </View>
        </View>
      </View>

      <View style={styles.body}>
        <View style={styles.metaTop}>
          <View style={styles.cityRow}>
            <MapPin size={12} color={UnoPalette.textSecondary} />
            <Text style={styles.cityText} numberOfLines={1}>
              {item.location_city}
            </Text>
          </View>

          {item.average_rating !== null && item.reviews_count > 0 ? (
            <View style={styles.ratingRow}>
              <Star size={12} color={UnoPalette.warning} fill={UnoPalette.warning} />
              <Text style={styles.ratingText}>
                {item.average_rating.toFixed(1)} ({item.reviews_count})
              </Text>
            </View>
          ) : (
            <Text style={styles.conditionText}>{formatConditionLabel(item.condition)}</Text>
          )}
        </View>

        <Text style={styles.title} numberOfLines={2}>
          {item.title}
        </Text>

        <View style={styles.priceRow}>
          <Text style={styles.price}>{formatRupiah(item.price_per_day)}</Text>
          <Text style={styles.perDay}>/ day</Text>
        </View>
      </View>
    </Pressable>
  );
}

const styles = StyleSheet.create({
  card: {
    backgroundColor: UnoPalette.white,
    borderRadius: Radius.lg,
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
    overflow: 'hidden',
  },
  compactCard: {
    width: 232,
  },
  fullCard: {
    width: '100%',
  },
  pressed: {
    opacity: 0.92,
  },
  compactMediaWrap: {
    height: 152,
    backgroundColor: UnoPalette.surfaceMuted,
    position: 'relative',
  },
  fullMediaWrap: {
    height: 210,
    backgroundColor: UnoPalette.surfaceMuted,
    position: 'relative',
  },
  image: {
    width: '100%',
    height: '100%',
  },
  topOverlay: {
    position: 'absolute',
    top: 10,
    left: 10,
    right: 10,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    gap: 8,
  },
  categoryChip: {
    maxWidth: '58%',
    backgroundColor: 'rgba(255, 255, 255, 0.94)',
    paddingHorizontal: 9,
    paddingVertical: 4,
    borderRadius: Radius.xs,
    borderWidth: 1,
    borderColor: 'rgba(31, 31, 31, 0.08)',
  },
  categoryChipText: {
    fontSize: 11,
    fontWeight: '700',
    color: UnoPalette.dark,
  },
  statusChip: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 5,
    paddingHorizontal: 8,
    paddingVertical: 4,
    borderRadius: Radius.xs,
  },
  statusAvailable: {
    backgroundColor: 'rgba(20, 20, 20, 0.85)',
  },
  statusUnavailable: {
    backgroundColor: '#E5E4DE',
  },
  statusDot: {
    width: 6,
    height: 6,
    borderRadius: 3,
  },
  statusText: {
    fontSize: 11,
    fontWeight: '700',
  },
  body: {
    padding: 14,
    gap: 6,
  },
  metaTop: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    gap: 8,
  },
  cityRow: {
    flex: 1,
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
  },
  cityText: {
    fontSize: 12,
    color: UnoPalette.textSecondary,
    fontWeight: '500',
  },
  ratingRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 3,
  },
  ratingText: {
    fontSize: 12,
    fontWeight: '700',
    color: UnoPalette.dark,
  },
  conditionText: {
    fontSize: 11,
    fontWeight: '700',
    color: UnoPalette.textSecondary,
  },
  title: {
    fontSize: 16,
    lineHeight: 22,
    fontWeight: '800',
    color: UnoPalette.dark,
    letterSpacing: -0.2,
  },
  priceRow: {
    flexDirection: 'row',
    alignItems: 'baseline',
    gap: 4,
    marginTop: 2,
  },
  price: {
    fontSize: 16,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  perDay: {
    fontSize: 12,
    fontWeight: '600',
    color: UnoPalette.textSecondary,
  },
});
