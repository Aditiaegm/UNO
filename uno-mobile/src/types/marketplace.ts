import type { MobileUser } from '@/types/auth';

export type ItemCondition = 'new' | 'like_new' | 'good' | 'fair';
export type ItemSortOption = 'latest' | 'price_low' | 'price_high' | 'highest_rated' | 'popular';

export interface MarketplaceCategory {
  id: number;
  name: string;
  slug: string;
  icon: string | null;
  description: string | null;
  available_items_count: number;
  image_path: string;
  image_url: string;
}

export interface ItemOwnerSummary {
  id: number;
  name: string;
  is_verified: boolean;
  city?: string | null;
  member_since?: string | null;
  average_rating?: number | null;
  reviews_count?: number;
}

export interface MarketplaceItemCard {
  id: number;
  title: string;
  slug: string;
  price_per_day: number;
  deposit_amount: number;
  condition: ItemCondition;
  location_city: string;
  pickup_location?: string | null;
  location_description?: string | null;
  latitude?: number | null;
  longitude?: number | null;
  status: string;
  min_rental_days: number;
  max_rental_days: number;
  views_count: number;
  average_rating: number | null;
  reviews_count: number;
  is_favorited: boolean;
  image_path: string;
  image_url: string;
  category: {
    id: number;
    name: string;
    slug: string;
  } | null;
  owner: ItemOwnerSummary | null;
}

export interface ItemReview {
  id: number;
  rating: number;
  comment: string | null;
  created_at: string | null;
  reviewer: {
    id: number;
    name: string;
  } | null;
}

export interface MarketplaceItemDetail extends MarketplaceItemCard {
  description: string;
  pickup_location?: string | null;
  location_description?: string | null;
  rules: string | null;
  gallery_paths: string[];
  gallery_urls: string[];
  unavailable_dates: string[];
  reviews: ItemReview[];
}

export interface RenterHomePayload {
  user: MobileUser;
  unread_notifications_count: number;
  stats: {
    active_bookings: number;
    pending_bookings: number;
    favorites_count: number;
  };
  nearby_city: string | null;
  categories: MarketplaceCategory[];
  featured_items: MarketplaceItemCard[];
  recommended_items: MarketplaceItemCard[];
  recent_items: MarketplaceItemCard[];
  nearby_items: MarketplaceItemCard[];
  favorite_ids: number[];
}

export interface ExploreItemsResponse {
  success: boolean;
  data: MarketplaceItemCard[];
  available_cities: string[];
  meta: {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
  };
}

export interface MapMarkerStyle {
  color: string;
  label_color: string;
  glyph: string;
}

export interface MapItem extends MarketplaceItemCard {
  latitude: number;
  longitude: number;
  pickup_location: string;
  location_description: string | null;
  marker_style: MapMarkerStyle;
  distance_km: number | null;
  distance_label: string | null;
  detail_url: string;
}

export interface MapsQueryParams {
  latitude?: number;
  longitude?: number;
  radius?: number;
  category?: string;
  min_price?: number;
  max_price?: number;
  keyword?: string;
  availability?: 'available' | 'all';
  north?: number;
  south?: number;
  east?: number;
  west?: number;
}

export interface MapsDefaultLocation {
  name: string;
  region: string;
  province: string;
  latitude: number;
  longitude: number;
  radius_km: number;
  zoom: number;
}

export interface MapsAreaHub {
  key: string;
  city: string;
  label: string;
  desc: string;
  lat: number;
  lng: number;
}

export interface MapsConfigResponse {
  success: boolean;
  data: {
    default_location: MapsDefaultLocation;
    radius_options: number[];
    area_hubs: MapsAreaHub[];
  };
}

export interface MapsListResponse {
  success: boolean;
  data: MapItem[];
  meta: {
    total: number;
    radius_km: number | null;
    center: {
      latitude: number;
      longitude: number;
    } | null;
    default_location?: MapsDefaultLocation;
  };
}
