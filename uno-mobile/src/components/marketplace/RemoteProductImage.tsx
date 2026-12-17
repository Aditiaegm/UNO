import { Image, ImageContentFit, type ImageStyle } from 'expo-image';
import React, { useState } from 'react';
import { StyleProp } from 'react-native';

import { resolveLocalFallbackAsset, resolveRemoteImageUri } from '@/utils/media';

interface RemoteProductImageProps {
  imageUrl?: string | null;
  imagePath?: string | null;
  accessibilityLabel: string;
  style?: StyleProp<ImageStyle>;
  contentFit?: ImageContentFit;
}

export function RemoteProductImage({
  imageUrl,
  imagePath,
  accessibilityLabel,
  style,
  contentFit = 'cover',
}: RemoteProductImageProps) {
  const [failed, setFailed] = useState(false);

  const normalizedUri = failed ? null : resolveRemoteImageUri(imageUrl, imagePath);
  const source = normalizedUri
    ? { uri: normalizedUri }
    : resolveLocalFallbackAsset(imagePath);

  return (
    <Image
      source={source}
      style={style}
      contentFit={contentFit}
      transition={180}
      accessibilityLabel={accessibilityLabel}
      onError={() => {
        if (!failed) {
          setFailed(true);
        }
      }}
    />
  );
}
