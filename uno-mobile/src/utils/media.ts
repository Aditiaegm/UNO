import type { ImageSource } from 'expo-image';

import { AppConfig } from '@/constants/config';

const LOCAL_PRODUCT_FALLBACKS: Record<string, ImageSource> = {
  'action-camera.jpg': require('@/assets/images/products/action-camera.jpg'),
  'camera.jpg': require('@/assets/images/products/camera.jpg'),
  'camping-table-set.jpg': require('@/assets/images/products/camping-table-set.jpg'),
  'camping-tent.jpg': require('@/assets/images/products/camping-tent.jpg'),
  'cordless-drill.jpg': require('@/assets/images/products/cordless-drill.jpg'),
  'game-console.jpg': require('@/assets/images/products/game-console.jpg'),
  'headphones.jpg': require('@/assets/images/products/headphones.jpg'),
  'laptop.jpg': require('@/assets/images/products/laptop.jpg'),
  'mountain-bike.jpg': require('@/assets/images/products/mountain-bike.jpg'),
  'portable-speaker.jpg': require('@/assets/images/products/portable-speaker.jpg'),
  'projector.jpg': require('@/assets/images/products/projector.jpg'),
  'suitcase.jpg': require('@/assets/images/products/suitcase.jpg'),
};

export function resolveLocalFallbackAsset(imagePath?: string | null): ImageSource {
  if (imagePath) {
    for (const [filename, asset] of Object.entries(LOCAL_PRODUCT_FALLBACKS)) {
      if (imagePath.includes(filename)) {
        return asset;
      }
    }
  }
  return LOCAL_PRODUCT_FALLBACKS['camera.jpg'];
}

export function resolveRemoteImageUri(imageUrl?: string | null, imagePath?: string | null): string | null {
  if (imagePath && AppConfig.webBaseUrl) {
    return `${AppConfig.webBaseUrl}/${imagePath.replace(/^\/+/, '')}`;
  }
  if (!imageUrl) {
    return null;
  }
  return imageUrl;
}
