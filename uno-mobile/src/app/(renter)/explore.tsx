import { router, useLocalSearchParams } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { MapPin, Search, SlidersHorizontal, X } from 'lucide-react-native';
import React, { useCallback, useEffect, useState } from 'react';
import {
  FlatList,
  Modal,
  Pressable,
  RefreshControl,
  ScrollView,
  StyleSheet,
  Text,
  TextInput,
  View,
} from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';

import { itemsApi } from '@/api/items';
import { ItemCard } from '@/components/marketplace/ItemCard';
import { StatusBanner } from '@/components/ui/StatusBanner';
import { UnoButton } from '@/components/ui/UnoButton';
import { UnoLogo } from '@/components/ui/UnoLogo';
import { UnoPalette } from '@/constants/colors';
import { Radius } from '@/constants/theme';
import type { NormalizedApiError } from '@/types/api';
import type {
  ItemCondition,
  ItemSortOption,
  MarketplaceCategory,
  MarketplaceItemCard,
} from '@/types/marketplace';

const SORT_OPTIONS: { key: ItemSortOption; label: string }[] = [
  { key: 'latest', label: 'Newest' },
  { key: 'price_low', label: 'Lowest Price' },
  { key: 'price_high', label: 'Highest Price' },
  { key: 'highest_rated', label: 'Highest Rating' },
];

const CONDITION_OPTIONS: { key: ItemCondition | ''; label: string }[] = [
  { key: '', label: 'Any Condition' },
  { key: 'new', label: 'Brand New' },
  { key: 'like_new', label: 'Like New' },
  { key: 'good', label: 'Good' },
  { key: 'fair', label: 'Fair' },
];

export default function ExploreScreen() {
  const params = useLocalSearchParams<{ category?: string; q?: string }>();
  const selectedCategory = typeof params.category === 'string' ? params.category : '';
  const appliedSearch = typeof params.q === 'string' ? params.q : '';

  const [searchDraft, setSearchDraft] = useState<string | null>(null);
  const [selectedCity, setSelectedCity] = useState('');
  const [selectedCondition, setSelectedCondition] = useState<ItemCondition | ''>('');
  const [minPrice, setMinPrice] = useState('');
  const [maxPrice, setMaxPrice] = useState('');
  const [sortBy, setSortBy] = useState<ItemSortOption>('latest');

  // Filter sheet temporary draft values
  const [filterVisible, setFilterVisible] = useState(false);
  const [draftCity, setDraftCity] = useState('');
  const [draftCondition, setDraftCondition] = useState<ItemCondition | ''>('');
  const [draftMinPrice, setDraftMinPrice] = useState('');
  const [draftMaxPrice, setDraftMaxPrice] = useState('');

  const [categories, setCategories] = useState<MarketplaceCategory[]>([]);
  const [availableCities, setAvailableCities] = useState<string[]>([]);
  const [items, setItems] = useState<MarketplaceItemCard[]>([]);
  const [currentPage, setCurrentPage] = useState(1);
  const [lastPage, setLastPage] = useState(1);
  const [totalItems, setTotalItems] = useState(0);

  const [loading, setLoading] = useState(true);
  const [loadingMore, setLoadingMore] = useState(false);
  const [refreshing, setRefreshing] = useState(false);
  const [errorMsg, setErrorMsg] = useState<string | null>(null);
  const [reloadNonce, setReloadNonce] = useState(0);

  const searchValue = searchDraft ?? appliedSearch;

  useEffect(() => {
    let active = true;
    itemsApi
      .categories()
      .then((res) => {
        if (active) setCategories(res.data);
      })
      .catch(() => {
        // Categories chip bar safely degrades if empty
      });
    return () => {
      active = false;
    };
  }, []);

  useEffect(() => {
    let active = true;

    async function loadInitialPage() {
      try {
        const res = await itemsApi.list({
          q: appliedSearch.trim() || undefined,
          category: selectedCategory || undefined,
          city: selectedCity.trim() || undefined,
          condition: selectedCondition || undefined,
          min_price: minPrice ? Number(minPrice) : undefined,
          max_price: maxPrice ? Number(maxPrice) : undefined,
          sort: sortBy,
          page: 1,
          per_page: 12,
        });

        if (!active) return;
        setAvailableCities(res.available_cities ?? []);
        setCurrentPage(res.meta.current_page);
        setLastPage(res.meta.last_page);
        setTotalItems(res.meta.total);
        setItems(res.data);
        setErrorMsg(null);
      } catch (err) {
        if (!active) return;
        const apiError = err as NormalizedApiError;
        setErrorMsg(apiError.message);
      } finally {
        if (active) {
          setLoading(false);
          setRefreshing(false);
        }
      }
    }

    void loadInitialPage();
    return () => {
      active = false;
    };
  }, [appliedSearch, maxPrice, minPrice, reloadNonce, selectedCategory, selectedCity, selectedCondition, sortBy]);

  const loadNextPage = useCallback(async () => {
    if (loadingMore || loading || currentPage >= lastPage) return;
    setLoadingMore(true);

    try {
      const res = await itemsApi.list({
        q: appliedSearch.trim() || undefined,
        category: selectedCategory || undefined,
        city: selectedCity.trim() || undefined,
        condition: selectedCondition || undefined,
        min_price: minPrice ? Number(minPrice) : undefined,
        max_price: maxPrice ? Number(maxPrice) : undefined,
        sort: sortBy,
        page: currentPage + 1,
        per_page: 12,
      });

      setCurrentPage(res.meta.current_page);
      setLastPage(res.meta.last_page);
      setTotalItems(res.meta.total);
      setItems((prev) => [...prev, ...res.data]);
    } catch {
      // Preserve loaded items on pagination network error
    } finally {
      setLoadingMore(false);
    }
  }, [
    appliedSearch,
    currentPage,
    lastPage,
    loading,
    loadingMore,
    maxPrice,
    minPrice,
    selectedCategory,
    selectedCity,
    selectedCondition,
    sortBy,
  ]);

  const triggerReload = () => {
    setLoading(true);
    setErrorMsg(null);
    setReloadNonce((n) => n + 1);
  };

  const handleCategorySelect = (slug: string) => {
    setLoading(true);
    router.setParams({ category: selectedCategory === slug ? '' : slug });
  };

  const handleSearchSubmit = () => {
    setLoading(true);
    router.setParams({ q: searchValue.trim() });
    setSearchDraft(null);
  };

  const handleClearSearch = () => {
    setSearchDraft('');
    setLoading(true);
    router.setParams({ q: '' });
  };

  const activeFilterCount =
    (selectedCity ? 1 : 0) +
    (selectedCondition ? 1 : 0) +
    (minPrice ? 1 : 0) +
    (maxPrice ? 1 : 0);

  const openFilterModal = () => {
    setDraftCity(selectedCity);
    setDraftCondition(selectedCondition);
    setDraftMinPrice(minPrice);
    setDraftMaxPrice(maxPrice);
    setFilterVisible(true);
  };

  const applyFilterDraft = () => {
    setLoading(true);
    setSelectedCity(draftCity);
    setSelectedCondition(draftCondition);
    setMinPrice(draftMinPrice.replace(/[^0-9]/g, ''));
    setMaxPrice(draftMaxPrice.replace(/[^0-9]/g, ''));
    setFilterVisible(false);
  };

  const resetAllFilters = () => {
    setLoading(true);
    setSearchDraft(null);
    router.setParams({ category: '', q: '' });
    setSelectedCity('');
    setSelectedCondition('');
    setMinPrice('');
    setMaxPrice('');
    setSortBy('latest');
    setDraftCity('');
    setDraftCondition('');
    setDraftMinPrice('');
    setDraftMaxPrice('');
    setFilterVisible(false);
  };

  return (
    <SafeAreaView style={styles.screen} edges={['top']}>
      <StatusBar style="dark" />

      {/* Top Search + Filter Header */}
      <View style={styles.topSection}>
        <View style={styles.titleRow}>
          <Text style={styles.heading}>Explore Marketplace</Text>
          <Text style={styles.countBadge}>
            {totalItems} item{totalItems === 1 ? '' : 's'}
          </Text>
        </View>

        <View style={styles.searchRow}>
          <View style={styles.searchBox}>
            <Search size={18} color={UnoPalette.textSecondary} />
            <TextInput
              value={searchValue}
              onChangeText={setSearchDraft}
              placeholder="Search item name or city..."
              placeholderTextColor={UnoPalette.textMuted}
              returnKeyType="search"
              onSubmitEditing={handleSearchSubmit}
              style={styles.searchInput}
              accessibilityLabel="Search marketplace items"
            />
            {searchValue ? (
              <Pressable
                onPress={handleClearSearch}
                accessibilityRole="button"
                accessibilityLabel="Clear search text"
                hitSlop={8}>
                <X size={16} color={UnoPalette.textSecondary} />
              </Pressable>
            ) : null}
          </View>

          <Pressable
            onPress={() =>
              router.push({
                pathname: '/maps',
                params: { category: selectedCategory, q: appliedSearch },
              })
            }
            accessibilityRole="button"
            accessibilityLabel="Explore rental items on U.N.O Maps"
            style={({ pressed }) => [
              styles.filterButton,
              { backgroundColor: UnoPalette.oxblood, borderColor: UnoPalette.oxblood },
              pressed && styles.filterButtonPressed,
            ]}>
            <MapPin size={18} color={UnoPalette.white} />
          </Pressable>

          <Pressable
            onPress={openFilterModal}
            accessibilityRole="button"
            accessibilityLabel="Open item filters"
            style={({ pressed }) => [
              styles.filterButton,
              activeFilterCount > 0 && styles.filterButtonActive,
              pressed && styles.filterButtonPressed,
            ]}>
            <SlidersHorizontal size={18} color={activeFilterCount > 0 ? UnoPalette.white : UnoPalette.oxblood} />
            {activeFilterCount > 0 ? (
              <View style={styles.filterCountDot}>
                <Text style={styles.filterCountText}>{activeFilterCount}</Text>
              </View>
            ) : null}
          </Pressable>
        </View>

        {/* Category Pills */}
        <ScrollView
          horizontal
          showsHorizontalScrollIndicator={false}
          contentContainerStyle={styles.pillsRow}>
          <Pressable
            onPress={() => {
              setLoading(true);
              router.setParams({ category: '' });
            }}
            style={[styles.pill, selectedCategory === '' && styles.pillActive]}>
            <Text style={[styles.pillText, selectedCategory === '' && styles.pillTextActive]}>
              All Categories
            </Text>
          </Pressable>
          {categories.map((cat) => {
            const active = selectedCategory === cat.slug;
            return (
              <Pressable
                key={cat.id}
                onPress={() => handleCategorySelect(cat.slug)}
                style={[styles.pill, active && styles.pillActive]}>
                <Text style={[styles.pillText, active && styles.pillTextActive]}>
                  {cat.name}
                </Text>
              </Pressable>
            );
          })}
        </ScrollView>

        {/* Sort Strip */}
        <ScrollView
          horizontal
          showsHorizontalScrollIndicator={false}
          contentContainerStyle={styles.pillsRow}>
          {SORT_OPTIONS.map((option) => {
            const active = sortBy === option.key;
            return (
              <Pressable
                key={option.key}
                onPress={() => {
                  setLoading(true);
                  setSortBy(option.key);
                }}
                style={[styles.sortChip, active && styles.sortChipActive]}>
                <Text style={[styles.sortText, active && styles.sortTextActive]}>
                  {option.label}
                </Text>
              </Pressable>
            );
          })}
        </ScrollView>
      </View>

      {/* Main Catalog List */}
      {loading && items.length === 0 ? (
        <View style={styles.centerBox}>
          <UnoLogo variant="symbol" theme="light" size="sm" animated loading />
          <Text style={styles.centerText}>Fetching available items...</Text>
        </View>
      ) : errorMsg && items.length === 0 ? (
        <View style={styles.errorWrap}>
          <StatusBanner type="error" title="Could not load marketplace" message={errorMsg} />
          <UnoButton title="Retry" onPress={triggerReload} variant="primary" />
        </View>
      ) : (
        <FlatList
          data={items}
          keyExtractor={(item) => String(item.id)}
          contentContainerStyle={styles.listContent}
          ItemSeparatorComponent={() => <View style={styles.separator} />}
          refreshControl={
            <RefreshControl
              refreshing={refreshing}
              onRefresh={() => {
                setRefreshing(true);
                setReloadNonce((n) => n + 1);
              }}
              tintColor={UnoPalette.dark}
            />
          }
          onEndReachedThreshold={0.35}
          onEndReached={() => void loadNextPage()}
          ListEmptyComponent={
            <View style={styles.emptyBox}>
              <Text style={styles.emptyTitle}>No matching items found</Text>
              <Text style={styles.emptySub}>
                Try adjusting your search keywords, price range, or location filter.
              </Text>
              <UnoButton
                title="Reset Filters"
                onPress={resetAllFilters}
                variant="outline"
                fullWidth={false}
              />
            </View>
          }
          ListFooterComponent={
            loadingMore ? (
              <View style={styles.footerLoader}>
                <UnoLogo variant="symbol" theme="light" size="xs" animated loading />
              </View>
            ) : undefined
          }
          renderItem={({ item }) => (
            <ItemCard
              item={item}
              variant="full"
              onPress={() =>
                router.push({ pathname: '/item/[id]', params: { id: String(item.id) } })
              }
            />
          )}
        />
      )}

      {/* Filter Modal */}
      <Modal
        visible={filterVisible}
        animationType="slide"
        transparent
        onRequestClose={() => setFilterVisible(false)}>
        <View style={styles.modalBackdrop}>
          <View style={styles.modalSheet}>
            <View style={styles.modalHeader}>
              <Text style={styles.modalTitle}>Filter Items</Text>
              <Pressable
                onPress={() => setFilterVisible(false)}
                accessibilityRole="button"
                accessibilityLabel="Close filter modal"
                style={styles.closeModalBtn}>
                <X size={20} color={UnoPalette.dark} />
              </Pressable>
            </View>

            <ScrollView contentContainerStyle={styles.modalScroll} showsVerticalScrollIndicator={false}>
              {/* Price Range */}
              <View style={styles.filterGroup}>
                <Text style={styles.filterLabel}>Daily Price Range (Rp)</Text>
                <View style={styles.priceRow}>
                  <TextInput
                    value={draftMinPrice}
                    onChangeText={setDraftMinPrice}
                    placeholder="Min price"
                    placeholderTextColor={UnoPalette.textMuted}
                    keyboardType="numeric"
                    style={styles.priceInput}
                  />
                  <Text style={styles.priceDash}>to</Text>
                  <TextInput
                    value={draftMaxPrice}
                    onChangeText={setDraftMaxPrice}
                    placeholder="Max price"
                    placeholderTextColor={UnoPalette.textMuted}
                    keyboardType="numeric"
                    style={styles.priceInput}
                  />
                </View>
              </View>

              {/* Location City */}
              <View style={styles.filterGroup}>
                <Text style={styles.filterLabel}>Location / City</Text>
                <TextInput
                  value={draftCity}
                  onChangeText={setDraftCity}
                  placeholder="Enter area or city (e.g. Karawang Barat, Cikampek)"
                  placeholderTextColor={UnoPalette.textMuted}
                  style={styles.cityInput}
                />
                {availableCities.length > 0 ? (
                  <View style={styles.chipWrap}>
                    {availableCities.map((city) => {
                      const active = draftCity.toLowerCase() === city.toLowerCase();
                      return (
                        <Pressable
                          key={city}
                          onPress={() => setDraftCity(active ? '' : city)}
                          style={[styles.pill, active && styles.pillActive]}>
                          <Text style={[styles.pillText, active && styles.pillTextActive]}>
                            {city}
                          </Text>
                        </Pressable>
                      );
                    })}
                  </View>
                ) : null}
              </View>

              {/* Item Condition */}
              <View style={styles.filterGroup}>
                <Text style={styles.filterLabel}>Item Condition</Text>
                <View style={styles.chipWrap}>
                  {CONDITION_OPTIONS.map((option) => {
                    const active = draftCondition === option.key;
                    return (
                      <Pressable
                        key={option.key || 'any'}
                        onPress={() => setDraftCondition(option.key)}
                        style={[styles.pill, active && styles.pillActive]}>
                        <Text style={[styles.pillText, active && styles.pillTextActive]}>
                          {option.label}
                        </Text>
                      </Pressable>
                    );
                  })}
                </View>
              </View>
            </ScrollView>

            <View style={styles.modalActions}>
              <View style={styles.modalActionItem}>
                <UnoButton title="Reset" onPress={resetAllFilters} variant="outline" />
              </View>
              <View style={styles.modalActionItem}>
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
  topSection: {
    paddingTop: 10,
    paddingBottom: 10,
    borderBottomWidth: 1,
    borderBottomColor: UnoPalette.borderLight,
    backgroundColor: UnoPalette.background,
    gap: 10,
  },
  titleRow: {
    paddingHorizontal: 20,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  heading: {
    fontSize: 24,
    fontWeight: '800',
    color: UnoPalette.dark,
    letterSpacing: -0.5,
  },
  countBadge: {
    fontSize: 12,
    fontWeight: '700',
    color: UnoPalette.textSecondary,
  },
  searchRow: {
    paddingHorizontal: 20,
    flexDirection: 'row',
    alignItems: 'center',
    gap: 10,
  },
  searchBox: {
    flex: 1,
    minHeight: 48,
    backgroundColor: UnoPalette.white,
    borderRadius: Radius.md,
    borderWidth: 1.5,
    borderColor: UnoPalette.dark,
    paddingHorizontal: 12,
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
  },
  searchInput: {
    flex: 1,
    fontSize: 14,
    color: UnoPalette.textPrimary,
    paddingVertical: 10,
  },
  filterButton: {
    width: 48,
    height: 48,
    borderRadius: Radius.md,
    borderWidth: 1.5,
    borderColor: UnoPalette.dark,
    backgroundColor: UnoPalette.white,
    alignItems: 'center',
    justifyContent: 'center',
    position: 'relative',
  },
  filterButtonActive: {
    backgroundColor: UnoPalette.wine,
    borderColor: UnoPalette.winePressed,
  },
  filterButtonPressed: {
    backgroundColor: UnoPalette.surfaceMuted,
  },
  filterCountDot: {
    position: 'absolute',
    top: 4,
    right: 4,
    minWidth: 16,
    height: 16,
    borderRadius: 8,
    backgroundColor: UnoPalette.dark,
    alignItems: 'center',
    justifyContent: 'center',
  },
  filterCountText: {
    fontSize: 10,
    fontWeight: '800',
    color: UnoPalette.white,
  },
  pillsRow: {
    paddingHorizontal: 20,
    gap: 8,
  },
  pill: {
    minHeight: 36,
    paddingHorizontal: 14,
    paddingVertical: 7,
    borderRadius: Radius.pill,
    backgroundColor: UnoPalette.white,
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
    justifyContent: 'center',
  },
  pillActive: {
    backgroundColor: UnoPalette.wine,
    borderColor: UnoPalette.winePressed,
  },
  pillText: {
    fontSize: 13,
    fontWeight: '600',
    color: UnoPalette.textPrimary,
  },
  pillTextActive: {
    fontWeight: '800',
    color: UnoPalette.white,
  },
  sortChip: {
    paddingHorizontal: 12,
    paddingVertical: 5,
    borderRadius: Radius.xs,
    backgroundColor: UnoPalette.surfaceMuted,
  },
  sortChipActive: {
    backgroundColor: UnoPalette.dark,
  },
  sortText: {
    fontSize: 12,
    fontWeight: '700',
    color: UnoPalette.textSecondary,
  },
  sortTextActive: {
    color: UnoPalette.white,
  },
  listContent: {
    padding: 20,
    paddingBottom: 32,
  },
  separator: {
    height: 14,
  },
  centerBox: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
    gap: 10,
  },
  centerText: {
    fontSize: 14,
    color: UnoPalette.textSecondary,
  },
  errorWrap: {
    padding: 20,
    gap: 12,
  },
  emptyBox: {
    backgroundColor: UnoPalette.white,
    borderRadius: Radius.lg,
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
    padding: 24,
    alignItems: 'center',
    gap: 10,
    marginTop: 20,
  },
  emptyTitle: {
    fontSize: 17,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  emptySub: {
    fontSize: 13,
    lineHeight: 19,
    color: UnoPalette.textSecondary,
    textAlign: 'center',
  },
  footerLoader: {
    paddingVertical: 18,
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
    maxHeight: '82%',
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
  closeModalBtn: {
    width: 44,
    height: 44,
    alignItems: 'flex-end',
    justifyContent: 'center',
  },
  modalScroll: {
    gap: 18,
    paddingBottom: 10,
  },
  filterGroup: {
    gap: 8,
  },
  filterLabel: {
    fontSize: 13,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  priceRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
  },
  priceInput: {
    flex: 1,
    minHeight: 46,
    borderRadius: Radius.sm,
    borderWidth: 1.5,
    borderColor: UnoPalette.borderLight,
    paddingHorizontal: 12,
    fontSize: 14,
    color: UnoPalette.textPrimary,
  },
  priceDash: {
    fontSize: 13,
    fontWeight: '600',
    color: UnoPalette.textSecondary,
  },
  cityInput: {
    minHeight: 46,
    borderRadius: Radius.sm,
    borderWidth: 1.5,
    borderColor: UnoPalette.borderLight,
    paddingHorizontal: 12,
    fontSize: 14,
    color: UnoPalette.textPrimary,
  },
  chipWrap: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 8,
  },
  modalActions: {
    flexDirection: 'row',
    gap: 10,
  },
  modalActionItem: {
    flex: 1,
  },
});
