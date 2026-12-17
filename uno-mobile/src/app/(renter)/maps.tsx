import * as Location from 'expo-location';
import { router, useLocalSearchParams } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import {
  ChevronLeft,
  List,
  LocateFixed,
  Map as MapIcon,
  Search,
  SlidersHorizontal,
  X,
} from 'lucide-react-native';
import React, { useEffect, useRef, useState } from 'react';
import {
  FlatList,
  Modal,
  Pressable,
  ScrollView,
  StyleSheet,
  Text,
  TextInput,
  View,
} from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';

import { itemsApi } from '@/api/items';
import { mapsApi } from '@/api/maps';
import { LeafletMapView, type MapRegionBounds } from '@/components/maps/LeafletMapView';
import { RemoteProductImage } from '@/components/marketplace/RemoteProductImage';
import { GlassPanel } from '@/components/ui/GlassPanel';
import { StatusBanner } from '@/components/ui/StatusBanner';
import { UnoButton } from '@/components/ui/UnoButton';
import { UnoLogo } from '@/components/ui/UnoLogo';
import { UnoPalette } from '@/constants/colors';
import { Elevation, Radius } from '@/constants/theme';
import type { NormalizedApiError } from '@/types/api';
import type { MapItem, MarketplaceCategory } from '@/types/marketplace';
import { formatRupiah } from '@/utils/format';

const DEFAULT_KARAWANG_CENTER = { latitude: -6.3061, longitude: 107.3022 };
const DEFAULT_RADIUS_KM = 25;
const DEFAULT_RADIUS_OPTIONS = [1, 5, 10, 25, 50, 100];

export default function UnoMapsScreen() {
  const params = useLocalSearchParams<{
    itemId?: string;
    lat?: string;
    lng?: string;
    category?: string;
    q?: string;
  }>();

  const initialLat = params.lat ? Number(params.lat) : DEFAULT_KARAWANG_CENTER.latitude;
  const initialLng = params.lng ? Number(params.lng) : DEFAULT_KARAWANG_CENTER.longitude;

  const [radiusOptions, setRadiusOptions] = useState<number[]>(DEFAULT_RADIUS_OPTIONS);
  const [defaultCenter, setDefaultCenter] = useState(DEFAULT_KARAWANG_CENTER);
  const [defaultRadiusKm, setDefaultRadiusKm] = useState<number>(DEFAULT_RADIUS_KM);

  const [viewMode, setViewMode] = useState<'map' | 'list'>('map');
  const [keywordInput, setKeywordInput] = useState(params.q ?? '');
  const [appliedKeyword, setAppliedKeyword] = useState(params.q ?? '');
  const [selectedCategory, setSelectedCategory] = useState(params.category ?? '');
  const [selectedRadius, setSelectedRadius] = useState<number | null>(
    params.itemId || params.q ? null : DEFAULT_RADIUS_KM
  );
  const [minPrice, setMinPrice] = useState('');
  const [maxPrice, setMaxPrice] = useState('');
  const [availability, setAvailability] = useState<'available' | 'all'>('available');
  const [mapBounds, setMapBounds] = useState<MapRegionBounds | null>(null);

  const [filterVisible, setFilterVisible] = useState(false);
  const [draftCategory, setDraftCategory] = useState('');
  const [draftRadius, setDraftRadius] = useState<number | null>(
    params.itemId || params.q ? null : DEFAULT_RADIUS_KM
  );
  const [draftMinPrice, setDraftMinPrice] = useState('');
  const [draftMaxPrice, setDraftMaxPrice] = useState('');
  const [draftAvailability, setDraftAvailability] = useState<'available' | 'all'>('available');

  const [categories, setCategories] = useState<MarketplaceCategory[]>([]);
  const [items, setItems] = useState<MapItem[]>([]);
  const [selectedItemId, setSelectedItemId] = useState<number | null>(
    params.itemId ? Number(params.itemId) : null
  );
  const [mapCenter, setMapCenter] = useState({ latitude: initialLat, longitude: initialLng });
  const [userLocation, setUserLocation] = useState<{ latitude: number; longitude: number } | null>(
    null
  );
  const [locating, setLocating] = useState(false);
  const [loading, setLoading] = useState(true);
  const [errorMsg, setErrorMsg] = useState<string | null>(null);
  const [locationBanner, setLocationBanner] = useState<string | null>(null);
  const [reloadNonce, setReloadNonce] = useState(0);

  const bottomListRef = useRef<FlatList<MapItem>>(null);

  useEffect(() => {
    let active = true;
    itemsApi
      .categories()
      .then((res) => {
        if (active) setCategories(res.data);
      })
      .catch(() => {
        // Optional category chips fail safely
      });

    mapsApi
      .config()
      .then((res) => {
        if (!active || !res.data) return;
        const cfg = res.data.default_location;
        if (cfg && typeof cfg.latitude === 'number' && typeof cfg.longitude === 'number') {
          setDefaultCenter({ latitude: cfg.latitude, longitude: cfg.longitude });
          if (!params.lat && !params.lng && !userLocation) {
            setMapCenter({ latitude: cfg.latitude, longitude: cfg.longitude });
          }
        }
        if (cfg?.radius_km) {
          setDefaultRadiusKm(cfg.radius_km);
        }
        if (Array.isArray(res.data.radius_options) && res.data.radius_options.length > 0) {
          setRadiusOptions(res.data.radius_options);
        }
      })
      .catch(() => {
        // Configurable default Karawang location falls back gracefully
      });

    return () => {
      active = false;
    };
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, []);

  useEffect(() => {
    let active = true;

    async function fetchItems() {
      try {
        const useNearbyEndpoint = Boolean(userLocation && selectedRadius);
        const activeCenter =
          userLocation ??
          (!appliedKeyword.trim() && !mapBounds && selectedRadius ? defaultCenter : null);

        const query = {
          keyword: appliedKeyword.trim() || undefined,
          category: selectedCategory || undefined,
          min_price: minPrice ? Number(minPrice) : undefined,
          max_price: maxPrice ? Number(maxPrice) : undefined,
          availability,
          latitude: activeCenter?.latitude,
          longitude: activeCenter?.longitude,
          radius: activeCenter ? (selectedRadius ?? undefined) : undefined,
          ...(mapBounds && !useNearbyEndpoint ? mapBounds : {}),
        };

        const res =
          useNearbyEndpoint && userLocation
            ? await mapsApi.nearby({
                ...query,
                latitude: userLocation.latitude,
                longitude: userLocation.longitude,
              })
            : await mapsApi.items(query);

        if (!active) return;
        setItems(res.data);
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

    void fetchItems();
    return () => {
      active = false;
    };
  }, [
    appliedKeyword,
    availability,
    defaultCenter,
    mapBounds,
    maxPrice,
    minPrice,
    reloadNonce,
    selectedCategory,
    selectedRadius,
    userLocation,
  ]);

  const handleUseMyLocation = async () => {
    setLocating(true);
    setLocationBanner(null);
    try {
      const { status } = await Location.requestForegroundPermissionsAsync();
      if (status !== 'granted') {
        setLocationBanner(
          'Location permission denied. Search by city name or drag the map to discover items.'
        );
        return;
      }

      const pos = await Location.getCurrentPositionAsync({});
      const nextLoc = {
        latitude: pos.coords.latitude,
        longitude: pos.coords.longitude,
      };
      setUserLocation(nextLoc);
      setMapCenter(nextLoc);
      setMapBounds(null);
      if (!selectedRadius) {
        setSelectedRadius(10);
      }
      setLoading(true);
    } catch {
      setLocationBanner('Unable to access GPS right now. Try searching a city name.');
    } finally {
      setLocating(false);
    }
  };

  const handleSelectMarker = (itemId: number) => {
    setSelectedItemId(itemId);
    const idx = items.findIndex((i) => i.id === itemId);
    if (idx >= 0 && bottomListRef.current) {
      try {
        bottomListRef.current.scrollToIndex({ index: idx, animated: true });
      } catch {
        // Ignore if FlatList item height layout has not measured yet
      }
    }
  };

  const openItemDetail = (itemId: number) => {
    router.push({ pathname: '/item/[id]', params: { id: String(itemId) } });
  };

  const openFilterModal = () => {
    setDraftCategory(selectedCategory);
    setDraftRadius(selectedRadius);
    setDraftMinPrice(minPrice);
    setDraftMaxPrice(maxPrice);
    setDraftAvailability(availability);
    setFilterVisible(true);
  };

  const applyFilterDraft = () => {
    setLoading(true);
    setSelectedCategory(draftCategory);
    setSelectedRadius(draftRadius);
    setMinPrice(draftMinPrice.replace(/[^0-9]/g, ''));
    setMaxPrice(draftMaxPrice.replace(/[^0-9]/g, ''));
    setAvailability(draftAvailability);
    setMapBounds(null);
    setFilterVisible(false);
  };

  const resetAllFilters = () => {
    setLoading(true);
    setKeywordInput('');
    setAppliedKeyword('');
    setSelectedCategory('');
    setSelectedRadius(defaultRadiusKm);
    setMinPrice('');
    setMaxPrice('');
    setAvailability('available');
    setMapBounds(null);
    setSelectedItemId(null);
    setDraftCategory('');
    setDraftRadius(defaultRadiusKm);
    if (!userLocation) {
      setMapCenter(defaultCenter);
    }
    setDraftMinPrice('');
    setDraftMaxPrice('');
    setDraftAvailability('available');
    setFilterVisible(false);
    setReloadNonce((n) => n + 1);
  };

  const activeFilterCount =
    (selectedCategory ? 1 : 0) +
    (selectedRadius ? 1 : 0) +
    (minPrice ? 1 : 0) +
    (maxPrice ? 1 : 0) +
    (availability === 'all' ? 1 : 0);

  return (
    <SafeAreaView style={styles.screen} edges={['top', 'bottom']}>
      <StatusBar style="dark" />

      {/* Full-Screen Interactive Map or Toggleable List View */}
      <View style={styles.stage}>
        {viewMode === 'map' ? (
          <LeafletMapView
            items={items}
            selectedItemId={selectedItemId}
            center={mapCenter}
            userLocation={userLocation}
            onSelectMarker={handleSelectMarker}
            onOpenItemDetail={openItemDetail}
            onRegionChangeEnd={(bounds) => {
              if (!userLocation || !selectedRadius) {
                setMapBounds(bounds);
              }
            }}
          />
        ) : (
          <FlatList
            data={items}
            keyExtractor={(item) => String(item.id)}
            contentContainerStyle={styles.listContent}
            ListEmptyComponent={
              !loading ? (
                <View style={styles.emptyCard}>
                  <Text style={styles.emptyTitle}>No nearby rental items found</Text>
                  <Text style={styles.emptySub}>
                    Widen your distance radius, pan the map, or reset active filters.
                  </Text>
                  <UnoButton
                    title="Reset Filters"
                    onPress={resetAllFilters}
                    variant="outline"
                    fullWidth={false}
                  />
                </View>
              ) : undefined
            }
            renderItem={({ item }) => (
              <Pressable
                onPress={() => openItemDetail(item.id)}
                style={[styles.listRowCard, Elevation.subtle]}>
                <RemoteProductImage
                  imageUrl={item.image_url}
                  imagePath={item.image_path}
                  accessibilityLabel={item.title}
                  style={styles.listThumb}
                />
                <View style={styles.listMeta}>
                  <View style={styles.listMetaTop}>
                    <Text style={styles.listCat}>{item.category?.name || 'Item'}</Text>
                    {item.distance_label ? (
                      <View style={styles.distBadge}>
                        <Text style={styles.distBadgeText}>{item.distance_label}</Text>
                      </View>
                    ) : null}
                  </View>
                  <Text style={styles.listTitle} numberOfLines={1}>
                    {item.title}
                  </Text>
                  <Text style={styles.listPickup} numberOfLines={1}>
                    {item.pickup_location || item.location_city}
                  </Text>
                  <View style={styles.listBottom}>
                    <Text style={styles.listPrice}>
                      {formatRupiah(item.price_per_day)}
                      <Text style={styles.listUnit}> /day</Text>
                    </Text>
                    <Text style={styles.listOwner}>
                      {item.owner?.name || 'Owner'} /{' '}
                      {item.status === 'available' ? 'Available' : 'Unavailable'}
                    </Text>
                  </View>
                </View>
              </Pressable>
            )}
          />
        )}

        {/* Floating Frosted Glass Search & Control Overlay */}
        <View style={styles.topOverlay} pointerEvents="box-none">
          <GlassPanel contentStyle={styles.searchDockInner} intensity={46}>
            <View style={styles.searchTopRow}>
              <Pressable
                onPress={() => (router.canGoBack() ? router.back() : router.replace('/home'))}
                accessibilityRole="button"
                accessibilityLabel="Back"
                style={styles.iconBtn}>
                <ChevronLeft size={20} color={UnoPalette.dark} />
              </Pressable>

              <View style={styles.searchInputWrap}>
                <Search size={16} color={UnoPalette.textSecondary} />
                <TextInput
                  value={keywordInput}
                  onChangeText={setKeywordInput}
                  placeholder="Search gear, city, pickup..."
                  placeholderTextColor={UnoPalette.textMuted}
                  returnKeyType="search"
                  onSubmitEditing={() => {
                    setLoading(true);
                    setMapBounds(null);
                    if (keywordInput.trim() && !userLocation && selectedRadius === defaultRadiusKm) {
                      setSelectedRadius(null);
                    }
                    setAppliedKeyword(keywordInput);
                  }}
                  style={styles.searchInput}
                />
                {keywordInput ? (
                  <Pressable
                    onPress={() => {
                      setKeywordInput('');
                      setAppliedKeyword('');
                    }}
                    hitSlop={8}>
                    <X size={15} color={UnoPalette.textSecondary} />
                  </Pressable>
                ) : null}
              </View>

              <Pressable
                onPress={openFilterModal}
                accessibilityRole="button"
                accessibilityLabel="Open map filters"
                style={[
                  styles.iconBtn,
                  activeFilterCount > 0 && styles.iconBtnActive,
                ]}>
                <SlidersHorizontal
                  size={18}
                  color={activeFilterCount > 0 ? UnoPalette.white : UnoPalette.dark}
                />
                {activeFilterCount > 0 ? (
                  <View style={styles.badgeDot}>
                    <Text style={styles.badgeDotText}>{activeFilterCount}</Text>
                  </View>
                ) : null}
              </Pressable>
            </View>

            <ScrollView
              horizontal
              showsHorizontalScrollIndicator={false}
              contentContainerStyle={styles.controlsStrip}>
              <Pressable
                onPress={() => void handleUseMyLocation()}
                disabled={locating}
                style={[styles.ctrlChip, userLocation && styles.ctrlChipActive]}>
                <LocateFixed
                  size={13}
                  color={userLocation ? UnoPalette.white : UnoPalette.dark}
                />
                <Text style={[styles.ctrlChipText, userLocation && styles.ctrlChipTextActive]}>
                  {locating ? 'Locating...' : userLocation ? 'Near Me' : 'Use GPS'}
                </Text>
              </Pressable>

              <Pressable
                onPress={() => setViewMode((m) => (m === 'map' ? 'list' : 'map'))}
                style={[styles.ctrlChip, styles.ctrlChipDark]}>
                {viewMode === 'map' ? (
                  <List size={13} color={UnoPalette.white} />
                ) : (
                  <MapIcon size={13} color={UnoPalette.white} />
                )}
                <Text style={styles.ctrlChipDarkText}>
                  {viewMode === 'map' ? 'List View' : 'Map View'}
                </Text>
              </Pressable>

              {radiusOptions.map((km) => {
                const active = selectedRadius === km;
                return (
                  <Pressable
                    key={km}
                    onPress={() => {
                      setLoading(true);
                      setSelectedRadius(active ? null : km);
                    }}
                    style={[styles.ctrlChip, active && styles.ctrlChipActive]}>
                    <Text style={[styles.ctrlChipText, active && styles.ctrlChipTextActive]}>
                      {km} km
                    </Text>
                  </Pressable>
                );
              })}

              {activeFilterCount > 0 || appliedKeyword ? (
                <Pressable onPress={resetAllFilters} style={styles.ctrlChip}>
                  <Text style={styles.ctrlChipText}>Reset</Text>
                </Pressable>
              ) : null}
            </ScrollView>
          </GlassPanel>

          {locationBanner ? (
            <View style={styles.bannerMargin}>
              <StatusBanner type="info" message={locationBanner} />
            </View>
          ) : null}

          {errorMsg ? (
            <View style={styles.bannerMargin}>
              <StatusBanner type="error" message={errorMsg} />
            </View>
          ) : null}
        </View>

        {/* Bottom Sheet Nearby Items Carousel in Map View */}
        {viewMode === 'map' ? (
          <View style={styles.bottomSheet} pointerEvents="box-none">
            <View style={styles.sheetHeaderPill}>
              {loading ? (
                <UnoLogo variant="symbol" theme="dark" size="xs" animated loading />
              ) : null}
              <Text style={styles.sheetHeaderText}>
                {items.length} rental item{items.length === 1 ? '' : 's'} visible
              </Text>
            </View>

            {items.length > 0 ? (
              <FlatList
                ref={bottomListRef}
                data={items}
                keyExtractor={(item) => `sheet-${item.id}`}
                horizontal
                showsHorizontalScrollIndicator={false}
                contentContainerStyle={styles.sheetCarousel}
                renderItem={({ item }) => {
                  const selected = selectedItemId === item.id;
                  return (
                    <Pressable
                      onPress={() => {
                        setSelectedItemId(item.id);
                        setMapCenter({ latitude: item.latitude, longitude: item.longitude });
                      }}
                      style={[
                        styles.sheetCard,
                        Elevation.dock,
                        selected && styles.sheetCardSelected,
                      ]}>
                      <RemoteProductImage
                        imageUrl={item.image_url}
                        imagePath={item.image_path}
                        accessibilityLabel={item.title}
                        style={styles.sheetThumb}
                      />
                      <View style={styles.sheetBody}>
                        <View style={styles.sheetMetaTop}>
                          <Text style={styles.sheetCat} numberOfLines={1}>
                            {item.category?.name || 'Gear'}
                          </Text>
                          {item.distance_label ? (
                            <View style={styles.distBadge}>
                              <Text style={styles.distBadgeText}>{item.distance_label}</Text>
                            </View>
                          ) : null}
                        </View>
                        <Text style={styles.sheetTitle} numberOfLines={1}>
                          {item.title}
                        </Text>
                        <Text style={styles.sheetOwner} numberOfLines={1}>
                          {item.owner?.name || 'Owner'} / {item.pickup_location}
                        </Text>
                        <View style={styles.sheetFooter}>
                          <Text style={styles.sheetPrice}>
                            {formatRupiah(item.price_per_day)}
                            <Text style={styles.listUnit}> /d</Text>
                          </Text>
                          <Pressable
                            onPress={() => openItemDetail(item.id)}
                            style={styles.viewBtn}>
                            <Text style={styles.viewBtnText}>View Details</Text>
                          </Pressable>
                        </View>
                      </View>
                    </Pressable>
                  );
                }}
              />
            ) : !loading ? (
              <View style={[styles.emptySheetBox, Elevation.subtle]}>
                <Text style={styles.emptyTitle}>No items match here</Text>
                <Pressable onPress={resetAllFilters} style={styles.viewBtn}>
                  <Text style={styles.viewBtnText}>Reset Filters</Text>
                </Pressable>
              </View>
            ) : null}
          </View>
        ) : null}
      </View>

      {/* Filter Modal */}
      <Modal
        visible={filterVisible}
        animationType="slide"
        transparent
        onRequestClose={() => setFilterVisible(false)}>
        <View style={styles.modalBackdrop}>
          <View style={styles.modalSheet}>
            <View style={styles.modalHeader}>
              <Text style={styles.modalTitle}>Filter U.N.O Maps</Text>
              <Pressable onPress={() => setFilterVisible(false)} style={styles.iconBtn}>
                <X size={20} color={UnoPalette.dark} />
              </Pressable>
            </View>

            <ScrollView contentContainerStyle={styles.modalBody} showsVerticalScrollIndicator={false}>
              <View style={styles.filterGroup}>
                <Text style={styles.filterLabel}>Category</Text>
                <View style={styles.chipsWrap}>
                  <Pressable
                    onPress={() => setDraftCategory('')}
                    style={[styles.modalChip, draftCategory === '' && styles.modalChipActive]}>
                    <Text
                      style={[
                        styles.modalChipText,
                        draftCategory === '' && styles.modalChipTextActive,
                      ]}>
                      All
                    </Text>
                  </Pressable>
                  {categories.map((cat) => {
                    const active = draftCategory === cat.slug;
                    return (
                      <Pressable
                        key={cat.id}
                        onPress={() => setDraftCategory(active ? '' : cat.slug)}
                        style={[styles.modalChip, active && styles.modalChipActive]}>
                        <Text
                          style={[
                            styles.modalChipText,
                            active && styles.modalChipTextActive,
                          ]}>
                          {cat.name}
                        </Text>
                      </Pressable>
                    );
                  })}
                </View>
              </View>

              <View style={styles.filterGroup}>
                <Text style={styles.filterLabel}>Distance Radius (requires GPS)</Text>
                <View style={styles.chipsWrap}>
                  <Pressable
                    onPress={() => setDraftRadius(null)}
                    style={[styles.modalChip, draftRadius === null && styles.modalChipActive]}>
                    <Text
                      style={[
                        styles.modalChipText,
                        draftRadius === null && styles.modalChipTextActive,
                      ]}>
                      Any
                    </Text>
                  </Pressable>
                  {radiusOptions.map((km) => {
                    const active = draftRadius === km;
                    return (
                      <Pressable
                        key={km}
                        onPress={() => setDraftRadius(km)}
                        style={[styles.modalChip, active && styles.modalChipActive]}>
                        <Text
                          style={[
                            styles.modalChipText,
                            active && styles.modalChipTextActive,
                          ]}>
                          {km} km
                        </Text>
                      </Pressable>
                    );
                  })}
                </View>
              </View>

              <View style={styles.filterGroup}>
                <Text style={styles.filterLabel}>Daily Rental Price (Rp)</Text>
                <View style={styles.priceRow}>
                  <TextInput
                    value={draftMinPrice}
                    onChangeText={setDraftMinPrice}
                    placeholder="Min Rp"
                    keyboardType="numeric"
                    style={styles.priceInput}
                  />
                  <TextInput
                    value={draftMaxPrice}
                    onChangeText={setDraftMaxPrice}
                    placeholder="Max Rp"
                    keyboardType="numeric"
                    style={styles.priceInput}
                  />
                </View>
              </View>

              <View style={styles.filterGroup}>
                <Text style={styles.filterLabel}>Availability</Text>
                <View style={styles.chipsWrap}>
                  <Pressable
                    onPress={() => setDraftAvailability('available')}
                    style={[
                      styles.modalChip,
                      draftAvailability === 'available' && styles.modalChipActive,
                    ]}>
                    <Text
                      style={[
                        styles.modalChipText,
                        draftAvailability === 'available' && styles.modalChipTextActive,
                      ]}>
                      Available Only
                    </Text>
                  </Pressable>
                  <Pressable
                    onPress={() => setDraftAvailability('all')}
                    style={[
                      styles.modalChip,
                      draftAvailability === 'all' && styles.modalChipActive,
                    ]}>
                    <Text
                      style={[
                        styles.modalChipText,
                        draftAvailability === 'all' && styles.modalChipTextActive,
                      ]}>
                      Show All
                    </Text>
                  </Pressable>
                </View>
              </View>
            </ScrollView>

            <View style={styles.modalActions}>
              <View style={styles.modalActionHalf}>
                <UnoButton title="Reset" onPress={resetAllFilters} variant="outline" />
              </View>
              <View style={styles.modalActionHalf}>
                <UnoButton title="Apply Filters" onPress={applyFilterDraft} variant="primary" />
              </View>
            </View>
          </View>
        </View>
      </Modal>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  screen: {
    flex: 1,
    backgroundColor: UnoPalette.background,
  },
  stage: {
    flex: 1,
    position: 'relative',
  },
  topOverlay: {
    position: 'absolute',
    top: 10,
    left: 12,
    right: 12,
    zIndex: 10,
  },
  searchDockInner: {
    padding: 10,
    gap: 8,
  },
  searchTopRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
  },
  iconBtn: {
    width: 42,
    height: 42,
    borderRadius: Radius.sm,
    backgroundColor: UnoPalette.white,
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
    alignItems: 'center',
    justifyContent: 'center',
    position: 'relative',
  },
  iconBtnActive: {
    backgroundColor: UnoPalette.wine,
    borderColor: UnoPalette.winePressed,
  },
  badgeDot: {
    position: 'absolute',
    top: 3,
    right: 3,
    minWidth: 15,
    height: 15,
    borderRadius: 8,
    backgroundColor: UnoPalette.dark,
    alignItems: 'center',
    justifyContent: 'center',
  },
  badgeDotText: {
    fontSize: 9,
    fontWeight: '800',
    color: UnoPalette.white,
  },
  searchInputWrap: {
    flex: 1,
    height: 42,
    borderRadius: Radius.sm,
    backgroundColor: UnoPalette.white,
    borderWidth: 1,
    borderColor: UnoPalette.dark,
    paddingHorizontal: 10,
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
  },
  searchInput: {
    flex: 1,
    fontSize: 13,
    color: UnoPalette.textPrimary,
    paddingVertical: 6,
  },
  controlsStrip: {
    gap: 6,
    paddingVertical: 2,
  },
  ctrlChip: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 5,
    paddingHorizontal: 11,
    paddingVertical: 6,
    borderRadius: Radius.pill,
    backgroundColor: UnoPalette.white,
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
  },
  ctrlChipActive: {
    backgroundColor: UnoPalette.wine,
    borderColor: UnoPalette.winePressed,
  },
  ctrlChipDark: {
    backgroundColor: UnoPalette.oxblood,
    borderColor: UnoPalette.oxblood,
  },
  ctrlChipText: {
    fontSize: 12,
    fontWeight: '700',
    color: UnoPalette.dark,
  },
  ctrlChipTextActive: {
    color: UnoPalette.white,
  },
  ctrlChipDarkText: {
    fontSize: 12,
    fontWeight: '700',
    color: UnoPalette.white,
  },
  bannerMargin: {
    marginTop: 8,
  },
  bottomSheet: {
    position: 'absolute',
    left: 0,
    right: 0,
    bottom: 12,
    gap: 8,
  },
  sheetHeaderPill: {
    alignSelf: 'center',
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
    backgroundColor: UnoPalette.dark,
    paddingHorizontal: 14,
    paddingVertical: 6,
    borderRadius: Radius.pill,
  },
  sheetHeaderText: {
    fontSize: 12,
    fontWeight: '700',
    color: UnoPalette.white,
  },
  sheetCarousel: {
    paddingHorizontal: 14,
    gap: 12,
  },
  sheetCard: {
    width: 288,
    flexDirection: 'row',
    backgroundColor: UnoPalette.white,
    borderRadius: Radius.md,
    borderWidth: 1.5,
    borderColor: UnoPalette.borderLight,
    overflow: 'hidden',
    padding: 10,
    gap: 10,
  },
  sheetCardSelected: {
    borderColor: UnoPalette.wine,
    backgroundColor: UnoPalette.roseSoft,
  },
  sheetThumb: {
    width: 82,
    height: 90,
    borderRadius: Radius.sm,
    backgroundColor: UnoPalette.surfaceMuted,
  },
  sheetBody: {
    flex: 1,
    justifyContent: 'space-between',
    gap: 3,
  },
  sheetMetaTop: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    gap: 4,
  },
  sheetCat: {
    fontSize: 10,
    fontWeight: '800',
    color: UnoPalette.textSecondary,
    textTransform: 'uppercase',
    flex: 1,
  },
  distBadge: {
    backgroundColor: UnoPalette.roseSoft,
    borderRadius: Radius.xs,
    paddingHorizontal: 6,
    paddingVertical: 2,
    borderWidth: 1,
    borderColor: UnoPalette.rose,
  },
  distBadgeText: {
    fontSize: 10,
    fontWeight: '800',
    color: UnoPalette.oxblood,
  },
  sheetTitle: {
    fontSize: 14,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  sheetOwner: {
    fontSize: 11,
    color: UnoPalette.textSecondary,
  },
  sheetFooter: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    marginTop: 2,
  },
  sheetPrice: {
    fontSize: 13,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  viewBtn: {
    backgroundColor: UnoPalette.wine,
    borderWidth: 1,
    borderColor: UnoPalette.winePressed,
    borderRadius: Radius.xs,
    paddingHorizontal: 9,
    paddingVertical: 5,
  },
  viewBtnText: {
    fontSize: 11,
    fontWeight: '800',
    color: UnoPalette.white,
  },
  emptySheetBox: {
    marginHorizontal: 16,
    backgroundColor: UnoPalette.white,
    borderRadius: Radius.md,
    padding: 14,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
  },
  listContent: {
    paddingTop: 126,
    paddingHorizontal: 16,
    paddingBottom: 28,
    gap: 12,
  },
  listRowCard: {
    flexDirection: 'row',
    backgroundColor: UnoPalette.white,
    borderRadius: Radius.md,
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
    padding: 12,
    gap: 12,
  },
  listThumb: {
    width: 88,
    height: 88,
    borderRadius: Radius.sm,
    backgroundColor: UnoPalette.surfaceMuted,
  },
  listMeta: {
    flex: 1,
    justifyContent: 'space-between',
    gap: 3,
  },
  listMetaTop: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  listCat: {
    fontSize: 11,
    fontWeight: '700',
    color: UnoPalette.textSecondary,
    textTransform: 'uppercase',
  },
  listTitle: {
    fontSize: 15,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  listPickup: {
    fontSize: 12,
    color: UnoPalette.textSecondary,
  },
  listBottom: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    marginTop: 4,
  },
  listPrice: {
    fontSize: 14,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  listUnit: {
    fontSize: 11,
    fontWeight: '600',
    color: UnoPalette.textSecondary,
  },
  listOwner: {
    fontSize: 11,
    color: UnoPalette.textSecondary,
  },
  emptyCard: {
    backgroundColor: UnoPalette.white,
    borderRadius: Radius.lg,
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
    padding: 24,
    alignItems: 'center',
    gap: 10,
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
  modalBackdrop: {
    flex: 1,
    backgroundColor: 'rgba(20, 20, 20, 0.45)',
    justifyContent: 'flex-end',
  },
  modalSheet: {
    backgroundColor: UnoPalette.white,
    borderTopLeftRadius: 22,
    borderTopRightRadius: 22,
    maxHeight: '84%',
    padding: 20,
    gap: 16,
  },
  modalHeader: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  modalTitle: {
    fontSize: 20,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  modalBody: {
    gap: 16,
  },
  filterGroup: {
    gap: 8,
  },
  filterLabel: {
    fontSize: 13,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  chipsWrap: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 8,
  },
  modalChip: {
    paddingHorizontal: 12,
    paddingVertical: 7,
    borderRadius: Radius.pill,
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
    backgroundColor: UnoPalette.white,
  },
  modalChipActive: {
    backgroundColor: UnoPalette.wine,
    borderColor: UnoPalette.winePressed,
  },
  modalChipText: {
    fontSize: 12,
    fontWeight: '700',
    color: UnoPalette.dark,
  },
  modalChipTextActive: {
    color: UnoPalette.white,
  },
  priceRow: {
    flexDirection: 'row',
    gap: 10,
  },
  priceInput: {
    flex: 1,
    minHeight: 44,
    borderRadius: Radius.sm,
    borderWidth: 1.5,
    borderColor: UnoPalette.borderLight,
    paddingHorizontal: 12,
    fontSize: 14,
  },
  modalActions: {
    flexDirection: 'row',
    gap: 10,
  },
  modalActionHalf: {
    flex: 1,
  },
});
