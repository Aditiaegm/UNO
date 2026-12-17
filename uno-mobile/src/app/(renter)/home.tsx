import * as Location from 'expo-location';
import { router } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import {
  Bell,
  ChevronRight,
  MapPin,
  MessageCircle,
  Search,
  ShieldCheck,
  ShieldAlert,
} from 'lucide-react-native';
import React, { useCallback, useEffect, useState } from 'react';
import {
  Alert,
  FlatList,
  Pressable,
  RefreshControl,
  ScrollView,
  StyleSheet,
  Text,
  View,
} from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';

import { itemsApi } from '@/api/items';
import { ItemCard } from '@/components/marketplace/ItemCard';
import { RemoteProductImage } from '@/components/marketplace/RemoteProductImage';
import { StatusBanner } from '@/components/ui/StatusBanner';
import { UnoButton } from '@/components/ui/UnoButton';
import { UnoLogo } from '@/components/ui/UnoLogo';
import { UnoPalette } from '@/constants/colors';
import { Elevation, Radius } from '@/constants/theme';
import { useAuth } from '@/store/AuthContext';
import type { NormalizedApiError } from '@/types/api';
import type { MarketplaceCategory, MarketplaceItemCard, RenterHomePayload } from '@/types/marketplace';

export default function RenterHomeScreen() {
  const { user, sessionNotice } = useAuth();

  const [homeData, setHomeData] = useState<RenterHomePayload | null>(null);
  const [detectedCity, setDetectedCity] = useState<string | undefined>(undefined);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [locating, setLocating] = useState(false);
  const [errorMsg, setErrorMsg] = useState<string | null>(null);

  const loadHome = useCallback(
    async (cityOverride?: string, isPullRefresh = false) => {
      if (!isPullRefresh) {
        setLoading(true);
      }
      setErrorMsg(null);

      try {
        const res = await itemsApi.renterHome(cityOverride ?? detectedCity);
        setHomeData(res.data);
      } catch (err) {
        const apiError = err as NormalizedApiError;
        setErrorMsg(apiError.message);
      } finally {
        setLoading(false);
        setRefreshing(false);
      }
    },
    [detectedCity]
  );

  useEffect(() => {
    let active = true;

    async function init() {
      let passiveCity: string | undefined;
      try {
        const perm = await Location.getForegroundPermissionsAsync();
        if (perm.granted) {
          const pos = await Location.getLastKnownPositionAsync();
          if (pos) {
            const [place] = await Location.reverseGeocodeAsync({
              latitude: pos.coords.latitude,
              longitude: pos.coords.longitude,
            });
            passiveCity = place?.city || place?.subregion || undefined;
            if (active && passiveCity) {
              setDetectedCity(passiveCity);
            }
          }
        }
      } catch {
        // Location detection is optional; silently fall back to profile city or default feed.
      }

      if (active) {
        await loadHome(passiveCity);
      }
    }

    void init();
    return () => {
      active = false;
    };
  }, [loadHome]);

  const handleRequestLocation = async () => {
    setLocating(true);
    try {
      const { status } = await Location.requestForegroundPermissionsAsync();
      if (status !== 'granted') {
        Alert.alert(
          'Location Permission Denied',
          'Enable location access in settings to surface rental items available in your city.'
        );
        return;
      }
      const pos = await Location.getCurrentPositionAsync({});
      const [place] = await Location.reverseGeocodeAsync({
        latitude: pos.coords.latitude,
        longitude: pos.coords.longitude,
      });
      const resolvedCity = place?.city || place?.subregion || place?.region || undefined;
      if (resolvedCity) {
        setDetectedCity(resolvedCity);
        await loadHome(resolvedCity);
      }
    } catch {
      Alert.alert('Location Unavailable', 'Could not determine your current city right now.');
    } finally {
      setLocating(false);
    }
  };

  const firstName = (homeData?.user?.name || user?.name || 'Renter').split(' ')[0];
  const isVerified = homeData?.user?.is_verified ?? user?.is_verified ?? false;
  const unreadCount = homeData?.unread_notifications_count ?? 0;

  const openItemDetail = (item: MarketplaceItemCard) => {
    router.push({ pathname: '/item/[id]', params: { id: String(item.id) } });
  };

  const openCategoryExplore = (cat: MarketplaceCategory) => {
    router.push({ pathname: '/(renter)/explore', params: { category: cat.slug } });
  };

  const handleNotificationPress = () => {
    Alert.alert(
      'Notifications',
      unreadCount > 0
        ? `You have ${unreadCount} unread notification${unreadCount > 1 ? 's' : ''}. Full Notification Center screen is scheduled in Phase 3.`
        : 'You are all caught up. Full Notification Center is scheduled in Phase 3.'
    );
  };

  return (
    <SafeAreaView style={styles.screen} edges={['top']}>
      <StatusBar style="dark" />
      <ScrollView
        showsVerticalScrollIndicator={false}
        contentContainerStyle={styles.scrollContent}
        refreshControl={
          <RefreshControl
            refreshing={refreshing}
            onRefresh={() => {
              setRefreshing(true);
              void loadHome(detectedCity, true);
            }}
            tintColor={UnoPalette.dark}
          />
        }>
        {/* Top Greeting & Notification Bar */}
        <View style={styles.header}>
          <View style={styles.headerTopRow}>
            <UnoLogo variant="horizontal" theme="light" size="sm" showTagline={false} animated />

            <View style={styles.headerActions}>
              <Pressable
                onPress={() => router.push('/(renter)/chat')}
                accessibilityRole="button"
                accessibilityLabel="Open Owner and Renter messages"
                style={({ pressed }) => [styles.notifButton, pressed && styles.notifPressed]}>
                <MessageCircle size={18} color={UnoPalette.oxblood} />
              </Pressable>

              <Pressable
                onPress={handleNotificationPress}
                accessibilityRole="button"
                accessibilityLabel={`Notifications, ${unreadCount} unread`}
                style={({ pressed }) => [styles.notifButton, pressed && styles.notifPressed]}>
                <Bell size={18} color={UnoPalette.oxblood} />
                {unreadCount > 0 ? (
                  <View style={styles.notifBadge}>
                    <Text style={styles.notifBadgeText}>
                      {unreadCount > 99 ? '99+' : unreadCount}
                    </Text>
                  </View>
                ) : null}
              </Pressable>
            </View>
          </View>

          <View style={styles.greetingBlock}>
            <Text style={styles.greetingTitle}>Hello, {firstName}</Text>
            <Text style={styles.greetingSub}>Instead of buying it, just use it.</Text>
          </View>

          <View style={styles.statusRow}>
            <View style={[styles.ktpChip, isVerified ? styles.ktpVerified : styles.ktpPending]}>
              {isVerified ? (
                <ShieldCheck size={14} color={UnoPalette.success} />
              ) : (
                <ShieldAlert size={14} color={UnoPalette.warning} />
              )}
              <Text
                style={[
                  styles.ktpText,
                  { color: isVerified ? UnoPalette.success : UnoPalette.warning },
                ]}>
                {isVerified ? 'KTP Verified' : 'KTP Verification Required to Book'}
              </Text>
            </View>

            <Pressable
              onPress={() => void handleRequestLocation()}
              disabled={locating}
              accessibilityRole="button"
              accessibilityLabel="Detect nearby rental city"
              style={({ pressed }) => [styles.cityPill, pressed && styles.cityPillPressed]}>
              <MapPin size={13} color={UnoPalette.dark} />
              <Text style={styles.cityPillText}>
                {locating ? 'Locating...' : homeData?.nearby_city || 'Set city'}
              </Text>
            </Pressable>

            <Pressable
              onPress={() => router.push('/maps')}
              accessibilityRole="button"
              accessibilityLabel="Open U.N.O interactive Maps"
              style={({ pressed }) => [
                styles.cityPill,
                { backgroundColor: UnoPalette.oxblood, borderColor: UnoPalette.oxblood },
                pressed && styles.cityPillPressed,
              ]}>
              <MapPin size={13} color={UnoPalette.white} />
              <Text style={[styles.cityPillText, { color: UnoPalette.white }]}>U.N.O Maps</Text>
            </Pressable>
          </View>

          {/* Search Entry Bar -> Explore */}
          <Pressable
            onPress={() => router.push('/(renter)/explore')}
            accessibilityRole="button"
            accessibilityLabel="Search rental items in Explore"
            style={({ pressed }) => [styles.searchTrigger, Elevation.subtle, pressed && styles.searchPressed]}>
            <Search size={18} color={UnoPalette.textSecondary} />
            <Text style={styles.searchPlaceholder}>Search cameras, laptops, tents, bikes...</Text>
            <View style={styles.searchAccentTag}>
              <Text style={styles.searchTagText}>Explore</Text>
            </View>
          </Pressable>
        </View>

        {sessionNotice ? (
          <View style={styles.bannerWrap}>
            <StatusBanner type="info" message={sessionNotice} />
          </View>
        ) : null}

        {loading && !homeData ? (
          <View style={styles.stateBox}>
            <UnoLogo variant="symbol" theme="light" size="sm" animated loading />
            <Text style={styles.stateText}>Loading marketplace items...</Text>
          </View>
        ) : errorMsg && !homeData ? (
          <View style={styles.stateBox}>
            <StatusBanner type="error" title="Could not load Home" message={errorMsg} />
            <UnoButton title="Retry" onPress={() => void loadHome()} variant="primary" />
          </View>
        ) : (
          <View style={styles.sections}>
            {/* Popular Categories */}
            {homeData && homeData.categories.length > 0 ? (
              <View style={styles.section}>
                <View style={styles.sectionHeader}>
                  <Text style={styles.sectionTitle}>Popular Categories</Text>
                  <Pressable
                    onPress={() => router.push('/(renter)/explore')}
                    accessibilityRole="button"
                    style={styles.seeAllButton}>
                    <Text style={styles.seeAllText}>All items</Text>
                    <ChevronRight size={15} color={UnoPalette.dark} />
                  </Pressable>
                </View>

                <FlatList
                  data={homeData.categories}
                  keyExtractor={(cat) => String(cat.id)}
                  horizontal
                  showsHorizontalScrollIndicator={false}
                  contentContainerStyle={styles.horizontalList}
                  renderItem={({ item: cat }) => (
                    <Pressable
                      onPress={() => openCategoryExplore(cat)}
                      accessibilityRole="button"
                      accessibilityLabel={`${cat.name}, ${cat.available_items_count} available items`}
                      style={({ pressed }) => [styles.categoryCard, Elevation.subtle, pressed && styles.pressed]}>
                      <RemoteProductImage
                        imageUrl={cat.image_url}
                        imagePath={cat.image_path}
                        accessibilityLabel={cat.name}
                        style={styles.categoryThumb}
                      />
                      <Text style={styles.categoryName} numberOfLines={1}>
                        {cat.name}
                      </Text>
                      <Text style={styles.categoryCount}>
                        {cat.available_items_count} item{cat.available_items_count === 1 ? '' : 's'}
                      </Text>
                    </Pressable>
                  )}
                />
              </View>
            ) : null}

            {/* Nearby Items (when city matched) */}
            {homeData && homeData.nearby_items.length > 0 ? (
              <View style={styles.section}>
                <View style={styles.sectionHeader}>
                  <Text style={styles.sectionTitle}>
                    Near {homeData.nearby_city}
                  </Text>
                  <Pressable
                    onPress={() =>
                      router.push({
                        pathname: '/(renter)/explore',
                        params: { q: homeData.nearby_city ?? '' },
                      })
                    }
                    accessibilityRole="button"
                    style={styles.seeAllButton}>
                    <Text style={styles.seeAllText}>See city</Text>
                    <ChevronRight size={15} color={UnoPalette.dark} />
                  </Pressable>
                </View>

                <FlatList
                  data={homeData.nearby_items}
                  keyExtractor={(item) => `nearby-${item.id}`}
                  horizontal
                  showsHorizontalScrollIndicator={false}
                  contentContainerStyle={styles.horizontalList}
                  renderItem={({ item }) => (
                    <ItemCard item={item} variant="compact" onPress={() => openItemDetail(item)} />
                  )}
                />
              </View>
            ) : null}

            {/* Featured Rental Items */}
            {homeData && homeData.featured_items.length > 0 ? (
              <View style={styles.section}>
                <View style={styles.sectionHeader}>
                  <Text style={styles.sectionTitle}>Featured Items</Text>
                  <Pressable
                    onPress={() => router.push('/(renter)/explore')}
                    accessibilityRole="button"
                    style={styles.seeAllButton}>
                    <Text style={styles.seeAllText}>Explore</Text>
                    <ChevronRight size={15} color={UnoPalette.dark} />
                  </Pressable>
                </View>

                <FlatList
                  data={homeData.featured_items}
                  keyExtractor={(item) => `featured-${item.id}`}
                  horizontal
                  showsHorizontalScrollIndicator={false}
                  contentContainerStyle={styles.horizontalList}
                  renderItem={({ item }) => (
                    <ItemCard item={item} variant="compact" onPress={() => openItemDetail(item)} />
                  )}
                />
              </View>
            ) : null}

            {/* Recommended For You */}
            {homeData && homeData.recommended_items.length > 0 ? (
              <View style={styles.section}>
                <View style={styles.sectionHeader}>
                  <Text style={styles.sectionTitle}>Recommended For You</Text>
                </View>

                <FlatList
                  data={homeData.recommended_items}
                  keyExtractor={(item) => `rec-${item.id}`}
                  horizontal
                  showsHorizontalScrollIndicator={false}
                  contentContainerStyle={styles.horizontalList}
                  renderItem={({ item }) => (
                    <ItemCard item={item} variant="compact" onPress={() => openItemDetail(item)} />
                  )}
                />
              </View>
            ) : null}

            {/* Recently Added Items */}
            <View style={styles.section}>
              <View style={styles.sectionHeader}>
                <Text style={styles.sectionTitle}>Recently Added</Text>
                <Pressable
                  onPress={() => router.push('/(renter)/explore')}
                  accessibilityRole="button"
                  style={styles.seeAllButton}>
                  <Text style={styles.seeAllText}>Browse all</Text>
                  <ChevronRight size={15} color={UnoPalette.dark} />
                </Pressable>
              </View>

              {homeData && homeData.recent_items.length > 0 ? (
                <View style={styles.verticalList}>
                  {homeData.recent_items.map((item) => (
                    <ItemCard
                      key={`recent-${item.id}`}
                      item={item}
                      variant="full"
                      onPress={() => openItemDetail(item)}
                    />
                  ))}
                </View>
              ) : (
                <View style={styles.emptyBox}>
                  <Text style={styles.emptyTitle}>No available items yet</Text>
                  <Text style={styles.emptySub}>
                    Pull down to refresh when new owner listings are published.
                  </Text>
                </View>
              )}
            </View>
          </View>
        )}
      </ScrollView>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  screen: {
    flex: 1,
    backgroundColor: UnoPalette.background,
  },
  scrollContent: {
    paddingBottom: 28,
  },
  header: {
    paddingHorizontal: 20,
    paddingTop: 10,
    paddingBottom: 18,
    gap: 14,
  },
  headerTopRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  headerActions: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 10,
  },
  notifButton: {
    minWidth: 44,
    minHeight: 44,
    borderRadius: Radius.sm,
    backgroundColor: UnoPalette.white,
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
    alignItems: 'center',
    justifyContent: 'center',
    position: 'relative',
  },
  notifPressed: {
    backgroundColor: UnoPalette.surfaceMuted,
  },
  notifBadge: {
    position: 'absolute',
    top: 6,
    right: 6,
    minWidth: 16,
    height: 16,
    paddingHorizontal: 4,
    borderRadius: 8,
    backgroundColor: UnoPalette.wine,
    borderWidth: 1,
    borderColor: UnoPalette.white,
    alignItems: 'center',
    justifyContent: 'center',
  },
  notifBadgeText: {
    fontSize: 9,
    fontWeight: '900',
    color: UnoPalette.white,
  },
  greetingBlock: {
    gap: 2,
  },
  greetingTitle: {
    fontSize: 26,
    lineHeight: 32,
    fontWeight: '800',
    color: UnoPalette.dark,
    letterSpacing: -0.6,
  },
  greetingSub: {
    fontSize: 14,
    color: UnoPalette.textSecondary,
  },
  statusRow: {
    flexDirection: 'row',
    alignItems: 'center',
    flexWrap: 'wrap',
    gap: 8,
  },
  ktpChip: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
    paddingHorizontal: 10,
    paddingVertical: 6,
    borderRadius: Radius.sm,
    borderWidth: 1,
  },
  ktpVerified: {
    backgroundColor: UnoPalette.successSurface,
    borderColor: '#B8E3D2',
  },
  ktpPending: {
    backgroundColor: UnoPalette.warningSurface,
    borderColor: '#F3D695',
  },
  ktpText: {
    fontSize: 12,
    fontWeight: '700',
  },
  cityPill: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 5,
    minHeight: 32,
    paddingHorizontal: 10,
    paddingVertical: 6,
    borderRadius: Radius.sm,
    backgroundColor: UnoPalette.white,
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
  },
  cityPillPressed: {
    backgroundColor: UnoPalette.surfaceMuted,
  },
  cityPillText: {
    fontSize: 12,
    fontWeight: '700',
    color: UnoPalette.dark,
  },
  searchTrigger: {
    minHeight: 52,
    flexDirection: 'row',
    alignItems: 'center',
    gap: 10,
    backgroundColor: UnoPalette.white,
    borderRadius: Radius.md,
    borderWidth: 1.5,
    borderColor: UnoPalette.dark,
    paddingLeft: 14,
    paddingRight: 8,
  },
  searchPressed: {
    backgroundColor: UnoPalette.surfaceMuted,
  },
  searchPlaceholder: {
    flex: 1,
    fontSize: 14,
    color: UnoPalette.textSecondary,
  },
  searchAccentTag: {
    backgroundColor: UnoPalette.wine,
    paddingHorizontal: 12,
    paddingVertical: 7,
    borderRadius: Radius.xs,
    borderWidth: 1,
    borderColor: UnoPalette.winePressed,
  },
  searchTagText: {
    fontSize: 12,
    fontWeight: '800',
    color: UnoPalette.white,
  },
  bannerWrap: {
    paddingHorizontal: 20,
    marginBottom: 12,
  },
  stateBox: {
    padding: 20,
    gap: 14,
    alignItems: 'center',
  },
  stateText: {
    fontSize: 14,
    color: UnoPalette.textSecondary,
  },
  sections: {
    gap: 24,
  },
  section: {
    gap: 12,
  },
  sectionHeader: {
    paddingHorizontal: 20,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  sectionTitle: {
    fontSize: 18,
    fontWeight: '800',
    color: UnoPalette.dark,
    letterSpacing: -0.3,
  },
  seeAllButton: {
    minHeight: 36,
    flexDirection: 'row',
    alignItems: 'center',
    gap: 2,
    paddingLeft: 8,
  },
  seeAllText: {
    fontSize: 13,
    fontWeight: '700',
    color: UnoPalette.dark,
  },
  horizontalList: {
    paddingHorizontal: 20,
    gap: 12,
  },
  categoryCard: {
    width: 124,
    backgroundColor: UnoPalette.white,
    borderRadius: Radius.md,
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
    padding: 8,
    gap: 7,
  },
  pressed: {
    opacity: 0.9,
  },
  categoryThumb: {
    width: '100%',
    height: 76,
    borderRadius: Radius.sm,
    backgroundColor: UnoPalette.surfaceMuted,
  },
  categoryName: {
    fontSize: 13,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  categoryCount: {
    fontSize: 11,
    color: UnoPalette.textSecondary,
    fontWeight: '600',
  },
  verticalList: {
    paddingHorizontal: 20,
    gap: 14,
  },
  emptyBox: {
    marginHorizontal: 20,
    backgroundColor: UnoPalette.white,
    borderRadius: Radius.md,
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
    padding: 20,
    alignItems: 'center',
    gap: 6,
  },
  emptyTitle: {
    fontSize: 15,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  emptySub: {
    fontSize: 13,
    color: UnoPalette.textSecondary,
    textAlign: 'center',
  },
});
