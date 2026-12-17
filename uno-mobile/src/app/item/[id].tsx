import { router, useLocalSearchParams } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import {
  ChevronLeft,
  Clock,
  Heart,
  MapPin,
  MessageCircle,
  ShieldCheck,
  Star,
} from 'lucide-react-native';
import React, { useEffect, useState } from 'react';
import {
  Alert,
  Dimensions,
  FlatList,
  NativeScrollEvent,
  NativeSyntheticEvent,
  Pressable,
  ScrollView,
  StyleSheet,
  Text,
  View,
} from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';

import { itemsApi } from '@/api/items';
import { AvailabilityCalendarPreview } from '@/components/marketplace/AvailabilityCalendarPreview';
import { ItemCard } from '@/components/marketplace/ItemCard';
import { RemoteProductImage } from '@/components/marketplace/RemoteProductImage';
import { GlassPanel } from '@/components/ui/GlassPanel';
import { StatusBanner } from '@/components/ui/StatusBanner';
import { UnoButton } from '@/components/ui/UnoButton';
import { UnoLogo } from '@/components/ui/UnoLogo';
import { UnoPalette } from '@/constants/colors';
import { Radius } from '@/constants/theme';
import { useAuth } from '@/store/AuthContext';
import type { NormalizedApiError } from '@/types/api';
import type { MarketplaceItemCard, MarketplaceItemDetail } from '@/types/marketplace';
import { formatConditionLabel, formatRupiah, formatShortDate } from '@/utils/format';

const { width: SCREEN_WIDTH } = Dimensions.get('window');

interface GallerySlide {
  url: string;
  path: string;
}

export default function ItemDetailScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const { user } = useAuth();

  const [item, setItem] = useState<MarketplaceItemDetail | null>(null);
  const [relatedItems, setRelatedItems] = useState<MarketplaceItemCard[]>([]);
  const [galleryIndex, setGalleryIndex] = useState(0);
  const [loading, setLoading] = useState(true);
  const [errorMsg, setErrorMsg] = useState<string | null>(null);

  const [reloadNonce, setReloadNonce] = useState(0);

  useEffect(() => {
    if (!id) return;
    let active = true;

    async function fetchDetail() {
      try {
        const res = await itemsApi.detail(id);
        if (!active) return;
        setItem(res.data.item);
        setRelatedItems(res.data.related_items);
        setGalleryIndex(0);
        setErrorMsg(null);
      } catch (err) {
        if (!active) return;
        const apiError = err as NormalizedApiError;
        setErrorMsg(apiError.message);
      } finally {
        if (active) {
          setLoading(false);
        }
      }
    }

    void fetchDetail();
    return () => {
      active = false;
    };
  }, [id, reloadNonce]);

  const handleRetry = () => {
    setLoading(true);
    setErrorMsg(null);
    setReloadNonce((n) => n + 1);
  };

  const slides: GallerySlide[] = item
    ? (item.gallery_urls.length > 0 ? item.gallery_urls : [item.image_url]).map((url, idx) => ({
        url,
        path: item.gallery_paths[idx] ?? item.image_path,
      }))
    : [];

  const handleGalleryScrollEnd = (e: NativeSyntheticEvent<NativeScrollEvent>) => {
    const idx = Math.round(e.nativeEvent.contentOffset.x / SCREEN_WIDTH);
    if (idx >= 0 && idx < slides.length) {
      setGalleryIndex(idx);
    }
  };

  const handleRentNowPress = () => {
    if (!item) return;

    if (!user?.is_verified) {
      Alert.alert(
        'KTP Verification Required',
        `Renters must hold Verified KTP status before booking ${item.title}. KTP upload & booking submission unlock in Phase 3.`
      );
      return;
    }

    Alert.alert(
      'Rent Request (Phase 3)',
      `Ready for ${item.title} (${formatRupiah(item.price_per_day)} / day, min ${item.min_rental_days} day). Interactive booking date submission connects in Phase 3.`
    );
  };

  const handleChatOwnerPress = () => {
    if (!item) return;
    Alert.alert(
      'Chat Owner (Phase 3)',
      `Item-linked conversation with ${item.owner?.name || 'Owner'} for ${item.title} connects in Phase 3.`
    );
  };

  const handleFavoritePress = () => {
    if (!item) return;
    Alert.alert(
      'Favorites (Phase 3)',
      `Saving ${item.title} to your Favorites connects to /api/v1/renter/favorites/${item.id}/toggle in Phase 3.`
    );
  };

  return (
    <SafeAreaView style={styles.screen} edges={['top', 'bottom']}>
      <StatusBar style="dark" />

      {loading ? (
        <View style={styles.centerState}>
          <Pressable
            onPress={() => router.back()}
            accessibilityRole="button"
            accessibilityLabel="Go back"
            style={styles.backFallbackBtn}>
            <ChevronLeft size={20} color={UnoPalette.dark} />
            <Text style={styles.backFallbackText}>Back</Text>
          </Pressable>
          <UnoLogo variant="symbol" theme="light" size="sm" animated loading />
          <Text style={styles.stateText}>Loading item details...</Text>
        </View>
      ) : errorMsg || !item ? (
        <View style={styles.errorContainer}>
          <Pressable
            onPress={() => router.back()}
            accessibilityRole="button"
            accessibilityLabel="Go back"
            style={styles.backFallbackBtn}>
            <ChevronLeft size={20} color={UnoPalette.dark} />
            <Text style={styles.backFallbackText}>Back</Text>
          </Pressable>
          <StatusBanner
            type="error"
            title="Item unavailable"
            message={errorMsg || 'Item details could not be loaded.'}
          />
          <UnoButton title="Retry" onPress={handleRetry} variant="primary" />
        </View>
      ) : (
        <>
          <ScrollView showsVerticalScrollIndicator={false} contentContainerStyle={styles.scrollBody}>
            {/* Product Gallery */}
            <View style={styles.galleryContainer}>
              <FlatList
                data={slides}
                keyExtractor={(s, idx) => `${s.path}-${idx}`}
                horizontal
                pagingEnabled
                showsHorizontalScrollIndicator={false}
                onMomentumScrollEnd={handleGalleryScrollEnd}
                renderItem={({ item: slide }) => (
                  <View style={styles.gallerySlide}>
                    <RemoteProductImage
                      imageUrl={slide.url}
                      imagePath={slide.path}
                      accessibilityLabel={item.title}
                      style={styles.galleryImage}
                    />
                  </View>
                )}
              />

              <Pressable
                onPress={() => router.back()}
                accessibilityRole="button"
                accessibilityLabel="Back to previous screen"
                style={styles.floatingBackBtn}>
                <ChevronLeft size={22} color={UnoPalette.dark} />
              </Pressable>

              <Pressable
                onPress={handleFavoritePress}
                accessibilityRole="button"
                accessibilityLabel="Add item to favorites"
                style={styles.floatingFavBtn}>
                <Heart
                  size={20}
                  color={item.is_favorited ? UnoPalette.wine : UnoPalette.dark}
                  fill={item.is_favorited ? UnoPalette.wine : 'transparent'}
                />
              </Pressable>

              <View style={styles.galleryCounter}>
                <Text style={styles.galleryCounterText}>
                  {galleryIndex + 1} / {Math.max(slides.length, 1)}
                </Text>
              </View>
            </View>

            <View style={styles.detailsStack}>
              {/* Header Tags & Title */}
              <View style={styles.tagsRow}>
                {item.category ? (
                  <View style={styles.categoryBadge}>
                    <Text style={styles.categoryBadgeText}>{item.category.name}</Text>
                  </View>
                ) : null}
                <View style={styles.conditionBadge}>
                  <Text style={styles.conditionBadgeText}>
                    {formatConditionLabel(item.condition)}
                  </Text>
                </View>
                <View
                  style={[
                    styles.statusBadge,
                    item.status === 'available' ? styles.statusOpen : styles.statusClosed,
                  ]}>
                  <Text style={styles.statusBadgeText}>
                    {item.status === 'available' ? 'Available' : 'Unavailable'}
                  </Text>
                </View>
              </View>

              <Text style={styles.itemTitle}>{item.title}</Text>

              <View style={styles.locationRow}>
                <MapPin size={15} color={UnoPalette.textSecondary} />
                <Text style={styles.locationText}>
                  {item.pickup_location || `${item.location_city} Public Pickup Area`}
                </Text>
              </View>
              {item.location_description ? (
                <Text style={[styles.locationText, { marginTop: -10, fontSize: 12 }]}>
                  {item.location_description}
                </Text>
              ) : null}
              {item.latitude !== null &&
              item.latitude !== undefined &&
              item.longitude !== null &&
              item.longitude !== undefined ? (
                <Pressable
                  onPress={() =>
                    router.push({
                      pathname: '/maps',
                      params: {
                        itemId: String(item.id),
                        lat: String(item.latitude),
                        lng: String(item.longitude),
                      },
                    })
                  }
                  style={{
                    alignSelf: 'flex-start',
                    flexDirection: 'row',
                    alignItems: 'center',
                    gap: 6,
                    backgroundColor: UnoPalette.roseSoft,
                    borderWidth: 1,
                    borderColor: UnoPalette.rose,
                    paddingHorizontal: 10,
                    paddingVertical: 6,
                    borderRadius: Radius.sm,
                    marginTop: -6,
                  }}>
                  <MapPin size={13} color={UnoPalette.oxblood} />
                  <Text style={{ fontSize: 12, fontWeight: '800', color: UnoPalette.oxblood }}>
                    View Pickup Area on U.N.O Maps
                  </Text>
                </Pressable>
              ) : null}

              {/* Pricing & Rental Terms Grid */}
              <View style={styles.pricingCard}>
                <View style={styles.priceMain}>
                  <Text style={styles.priceLabel}>Daily Rental Price</Text>
                  <View style={styles.priceValueRow}>
                    <Text style={styles.priceValue}>{formatRupiah(item.price_per_day)}</Text>
                    <Text style={styles.priceUnit}>/ day</Text>
                  </View>
                </View>

                <View style={styles.termsGrid}>
                  <View style={styles.termItem}>
                    <Text style={styles.termLabel}>Security Deposit</Text>
                    <Text style={styles.termValue}>
                      {item.deposit_amount > 0 ? formatRupiah(item.deposit_amount) : 'No deposit'}
                    </Text>
                  </View>
                  <View style={styles.termItem}>
                    <Text style={styles.termLabel}>Rental Duration</Text>
                    <View style={styles.durationRow}>
                      <Clock size={13} color={UnoPalette.dark} />
                      <Text style={styles.termValue}>
                        {item.min_rental_days} to {item.max_rental_days} days
                      </Text>
                    </View>
                  </View>
                </View>

                <Text style={styles.paymentNote}>
                  Payment is arranged directly between Renter and Owner after approval.
                </Text>
              </View>

              {/* Owner Card */}
              {item.owner ? (
                <View style={styles.ownerCard}>
                  <View style={styles.ownerAvatar}>
                    <Text style={styles.ownerAvatarText}>
                      {item.owner.name[0]?.toUpperCase() ?? 'O'}
                    </Text>
                  </View>
                  <View style={styles.ownerMeta}>
                    <View style={styles.ownerNameRow}>
                      <Text style={styles.ownerName}>{item.owner.name}</Text>
                      {item.owner.is_verified ? (
                        <View style={styles.verifiedTag}>
                          <ShieldCheck size={13} color={UnoPalette.success} />
                          <Text style={styles.verifiedTagText}>Verified</Text>
                        </View>
                      ) : null}
                    </View>
                    <Text style={styles.ownerSub}>
                      {item.owner.city || item.location_city}
                      {item.owner.member_since ? ` / Member since ${item.owner.member_since}` : ''}
                    </Text>
                  </View>

                  {item.owner.average_rating !== null &&
                  item.owner.average_rating !== undefined &&
                  (item.owner.reviews_count ?? 0) > 0 ? (
                    <View style={styles.ownerRating}>
                      <Star size={14} color={UnoPalette.warning} fill={UnoPalette.warning} />
                      <Text style={styles.ownerRatingNum}>
                        {item.owner.average_rating.toFixed(1)}
                      </Text>
                      <Text style={styles.ownerRatingCount}>
                        ({item.owner.reviews_count})
                      </Text>
                    </View>
                  ) : null}
                </View>
              ) : null}

              {/* Description & Rules */}
              <View style={styles.sectionBox}>
                <Text style={styles.sectionTitle}>Item Description</Text>
                <Text style={styles.bodyCopy}>{item.description}</Text>

                {item.rules ? (
                  <View style={styles.rulesBlock}>
                    <Text style={styles.rulesTitle}>Rental Rules</Text>
                    <Text style={styles.bodyCopy}>{item.rules}</Text>
                  </View>
                ) : null}
              </View>

              {/* Real Availability Calendar */}
              <AvailabilityCalendarPreview unavailableDates={item.unavailable_dates} />

              {/* Reviews */}
              <View style={styles.sectionBox}>
                <View style={styles.reviewHeader}>
                  <Text style={styles.sectionTitle}>
                    Renter Reviews ({item.reviews_count})
                  </Text>
                  {item.average_rating !== null && item.reviews_count > 0 ? (
                    <View style={styles.ratingBadge}>
                      <Star size={13} color={UnoPalette.warning} fill={UnoPalette.warning} />
                      <Text style={styles.ratingBadgeText}>{item.average_rating.toFixed(1)}</Text>
                    </View>
                  ) : null}
                </View>

                {item.reviews.length > 0 ? (
                  <View style={styles.reviewsList}>
                    {item.reviews.map((review) => (
                      <View key={review.id} style={styles.reviewItem}>
                        <View style={styles.reviewTop}>
                          <Text style={styles.reviewerName}>
                            {review.reviewer?.name || 'Renter'}
                          </Text>
                          <View style={styles.reviewStars}>
                            <Star size={12} color={UnoPalette.warning} fill={UnoPalette.warning} />
                            <Text style={styles.reviewScore}>{review.rating}/5</Text>
                          </View>
                        </View>
                        {review.comment ? (
                          <Text style={styles.reviewComment}>{review.comment}</Text>
                        ) : null}
                        {review.created_at ? (
                          <Text style={styles.reviewDate}>{formatShortDate(review.created_at)}</Text>
                        ) : null}
                      </View>
                    ))}
                  </View>
                ) : (
                  <Text style={styles.emptyReview}>No reviews submitted for this item yet.</Text>
                )}
              </View>

              {/* Related Items */}
              {relatedItems.length > 0 ? (
                <View style={styles.relatedSection}>
                  <Text style={styles.sectionTitle}>Similar Items</Text>
                  <FlatList
                    data={relatedItems}
                    keyExtractor={(rel) => `rel-${rel.id}`}
                    horizontal
                    showsHorizontalScrollIndicator={false}
                    contentContainerStyle={styles.relatedList}
                    renderItem={({ item: related }) => (
                      <ItemCard
                        item={related}
                        variant="compact"
                        onPress={() =>
                          router.push({
                            pathname: '/item/[id]',
                            params: { id: String(related.id) },
                          })
                        }
                      />
                    )}
                  />
                </View>
              ) : null}
            </View>
          </ScrollView>

          {/* Sticky Action Dock */}
          <View style={styles.dockWrap}>
            <GlassPanel contentStyle={styles.dockInner} intensity={46}>
              <View style={styles.dockRow}>
                <UnoButton
                  title="Chat Owner"
                  onPress={handleChatOwnerPress}
                  variant="outline"
                  fullWidth={false}
                  style={styles.chatBtn}
                  icon={<MessageCircle size={17} color={UnoPalette.dark} />}
                />
                <UnoButton
                  title="Rent Now"
                  onPress={handleRentNowPress}
                  variant="primary"
                  fullWidth={false}
                  style={styles.rentBtn}
                  disabled={item.status !== 'available'}
                />
              </View>
            </GlassPanel>
          </View>
        </>
      )}
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  screen: {
    flex: 1,
    backgroundColor: UnoPalette.background,
  },
  centerState: {
    flex: 1,
    padding: 20,
    alignItems: 'center',
    justifyContent: 'center',
    gap: 12,
  },
  errorContainer: {
    flex: 1,
    padding: 20,
    gap: 14,
  },
  backFallbackBtn: {
    alignSelf: 'flex-start',
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
    minHeight: 44,
    paddingHorizontal: 10,
    borderRadius: Radius.sm,
    backgroundColor: UnoPalette.surfaceMuted,
    marginBottom: 8,
  },
  backFallbackText: {
    fontSize: 14,
    fontWeight: '700',
    color: UnoPalette.dark,
  },
  stateText: {
    fontSize: 14,
    color: UnoPalette.textSecondary,
  },
  scrollBody: {
    paddingBottom: 112,
  },
  galleryContainer: {
    height: 310,
    backgroundColor: UnoPalette.dark,
    position: 'relative',
  },
  gallerySlide: {
    width: SCREEN_WIDTH,
    height: 310,
  },
  galleryImage: {
    width: '100%',
    height: '100%',
  },
  floatingBackBtn: {
    position: 'absolute',
    top: 14,
    left: 16,
    width: 44,
    height: 44,
    borderRadius: 22,
    backgroundColor: 'rgba(255, 255, 255, 0.92)',
    alignItems: 'center',
    justifyContent: 'center',
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
  },
  floatingFavBtn: {
    position: 'absolute',
    top: 14,
    right: 16,
    width: 44,
    height: 44,
    borderRadius: 22,
    backgroundColor: 'rgba(255, 255, 255, 0.92)',
    alignItems: 'center',
    justifyContent: 'center',
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
  },
  galleryCounter: {
    position: 'absolute',
    bottom: 14,
    right: 16,
    backgroundColor: 'rgba(20, 20, 20, 0.82)',
    paddingHorizontal: 10,
    paddingVertical: 5,
    borderRadius: Radius.pill,
  },
  galleryCounterText: {
    fontSize: 11,
    fontWeight: '700',
    color: UnoPalette.white,
  },
  detailsStack: {
    padding: 20,
    gap: 16,
  },
  tagsRow: {
    flexDirection: 'row',
    alignItems: 'center',
    flexWrap: 'wrap',
    gap: 8,
  },
  categoryBadge: {
    backgroundColor: UnoPalette.dark,
    paddingHorizontal: 10,
    paddingVertical: 4,
    borderRadius: Radius.xs,
  },
  categoryBadgeText: {
    fontSize: 11,
    fontWeight: '700',
    color: UnoPalette.white,
  },
  conditionBadge: {
    backgroundColor: UnoPalette.white,
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
    paddingHorizontal: 10,
    paddingVertical: 4,
    borderRadius: Radius.xs,
  },
  conditionBadgeText: {
    fontSize: 11,
    fontWeight: '700',
    color: UnoPalette.dark,
  },
  statusBadge: {
    paddingHorizontal: 10,
    paddingVertical: 4,
    borderRadius: Radius.xs,
  },
  statusOpen: {
    backgroundColor: UnoPalette.roseSoft,
    borderWidth: 1,
    borderColor: UnoPalette.rose,
  },
  statusClosed: {
    backgroundColor: UnoPalette.surfaceMuted,
  },
  statusBadgeText: {
    fontSize: 11,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  itemTitle: {
    fontSize: 25,
    lineHeight: 31,
    fontWeight: '800',
    color: UnoPalette.dark,
    letterSpacing: -0.5,
  },
  locationRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
    marginTop: -6,
  },
  locationText: {
    fontSize: 14,
    color: UnoPalette.textSecondary,
    flex: 1,
  },
  pricingCard: {
    backgroundColor: UnoPalette.white,
    borderRadius: Radius.md,
    borderWidth: 1.5,
    borderColor: UnoPalette.dark,
    padding: 16,
    gap: 12,
  },
  priceMain: {
    gap: 2,
  },
  priceLabel: {
    fontSize: 12,
    fontWeight: '700',
    color: UnoPalette.textSecondary,
  },
  priceValueRow: {
    flexDirection: 'row',
    alignItems: 'baseline',
    gap: 6,
  },
  priceValue: {
    fontSize: 24,
    fontWeight: '900',
    color: UnoPalette.dark,
  },
  priceUnit: {
    fontSize: 13,
    fontWeight: '600',
    color: UnoPalette.textSecondary,
  },
  termsGrid: {
    flexDirection: 'row',
    gap: 12,
    paddingTop: 10,
    borderTopWidth: 1,
    borderTopColor: UnoPalette.borderLight,
  },
  termItem: {
    flex: 1,
    gap: 3,
  },
  termLabel: {
    fontSize: 11,
    fontWeight: '700',
    color: UnoPalette.textSecondary,
  },
  durationRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
  },
  termValue: {
    fontSize: 13,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  paymentNote: {
    fontSize: 12,
    color: UnoPalette.textSecondary,
    backgroundColor: UnoPalette.background,
    paddingHorizontal: 10,
    paddingVertical: 7,
    borderRadius: Radius.xs,
  },
  ownerCard: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
    backgroundColor: UnoPalette.white,
    borderRadius: Radius.md,
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
    padding: 14,
  },
  ownerAvatar: {
    width: 44,
    height: 44,
    borderRadius: Radius.sm,
    backgroundColor: UnoPalette.oxblood,
    borderWidth: 1,
    borderColor: UnoPalette.rose,
    alignItems: 'center',
    justifyContent: 'center',
  },
  ownerAvatarText: {
    fontSize: 17,
    fontWeight: '900',
    color: UnoPalette.white,
  },
  ownerMeta: {
    flex: 1,
    gap: 3,
  },
  ownerNameRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
    flexWrap: 'wrap',
  },
  ownerName: {
    fontSize: 15,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  verifiedTag: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 3,
    backgroundColor: UnoPalette.successSurface,
    paddingHorizontal: 7,
    paddingVertical: 2,
    borderRadius: Radius.xs,
  },
  verifiedTagText: {
    fontSize: 11,
    fontWeight: '700',
    color: UnoPalette.success,
  },
  ownerSub: {
    fontSize: 12,
    color: UnoPalette.textSecondary,
  },
  ownerRating: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 3,
  },
  ownerRatingNum: {
    fontSize: 13,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  ownerRatingCount: {
    fontSize: 12,
    color: UnoPalette.textSecondary,
  },
  sectionBox: {
    backgroundColor: UnoPalette.white,
    borderRadius: Radius.md,
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
    padding: 16,
    gap: 10,
  },
  sectionTitle: {
    fontSize: 15,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  bodyCopy: {
    fontSize: 14,
    lineHeight: 21,
    color: UnoPalette.textPrimary,
  },
  rulesBlock: {
    marginTop: 4,
    paddingTop: 10,
    borderTopWidth: 1,
    borderTopColor: UnoPalette.borderLight,
    gap: 4,
  },
  rulesTitle: {
    fontSize: 13,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  reviewHeader: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  ratingBadge: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
    backgroundColor: UnoPalette.roseSoft,
    paddingHorizontal: 8,
    paddingVertical: 3,
    borderRadius: Radius.xs,
  },
  ratingBadgeText: {
    fontSize: 12,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  reviewsList: {
    gap: 12,
  },
  reviewItem: {
    paddingTop: 10,
    borderTopWidth: 1,
    borderTopColor: UnoPalette.borderLight,
    gap: 4,
  },
  reviewTop: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  reviewerName: {
    fontSize: 13,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  reviewStars: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 3,
  },
  reviewScore: {
    fontSize: 12,
    fontWeight: '700',
    color: UnoPalette.dark,
  },
  reviewComment: {
    fontSize: 13,
    lineHeight: 19,
    color: UnoPalette.textPrimary,
  },
  reviewDate: {
    fontSize: 11,
    color: UnoPalette.textSecondary,
  },
  emptyReview: {
    fontSize: 13,
    color: UnoPalette.textSecondary,
  },
  relatedSection: {
    gap: 10,
  },
  relatedList: {
    gap: 12,
  },
  dockWrap: {
    position: 'absolute',
    left: 14,
    right: 14,
    bottom: 12,
  },
  dockInner: {
    padding: 12,
  },
  dockRow: {
    flexDirection: 'row',
    gap: 10,
  },
  chatBtn: {
    flex: 1,
  },
  rentBtn: {
    flex: 1.25,
  },
});
