import React, { useEffect, useMemo, useRef } from 'react';
import { Platform, StyleSheet, Text, View } from 'react-native';
import WebView, { type WebViewMessageEvent, type WebViewProps } from 'react-native-webview';

import { UnoPalette } from '@/constants/colors';
import type { MapItem } from '@/types/marketplace';

interface WebViewHandle {
  injectJavaScript: (script: string) => void;
}

const NativeWebView = WebView as unknown as React.ComponentType<
  WebViewProps & React.RefAttributes<WebViewHandle>
>;

export interface MapRegionBounds {
  north: number;
  south: number;
  east: number;
  west: number;
}

interface LeafletMapViewProps {
  items: MapItem[];
  selectedItemId: number | null;
  center: { latitude: number; longitude: number };
  userLocation: { latitude: number; longitude: number } | null;
  onSelectMarker: (itemId: number) => void;
  onOpenItemDetail: (itemId: number) => void;
  onRegionChangeEnd?: (bounds: MapRegionBounds) => void;
}

const LEAFLET_HTML = `<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<style>
  html, body, #map { margin: 0; padding: 0; width: 100%; height: 100%; background: #FAF6F0; font-family: -apple-system, BlinkMacSystemFont, 'Inter', sans-serif; }
  .leaflet-control-attribution { font-size: 9px !important; opacity: 0.75; }
  .uno-pill {
    display: inline-flex;
    align-items: center;
    padding: 5px 9px;
    border-radius: 999px;
    border: 1.5px solid #451C27;
    font-weight: 800;
    font-size: 11px;
    white-space: nowrap;
    box-shadow: 0 4px 12px rgba(41,35,38,0.26);
  }
  .uno-popup-btn {
    display: inline-block;
    background: #762F3E;
    color: #FFFFFF;
    border: 1px solid #451C27;
    border-radius: 8px;
    padding: 5px 10px;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
  }
</style>
</head>
<body>
<div id="map"></div>
<script>
  var map = L.map('map', { zoomControl: false }).setView([-6.3061, 107.3022], 12);
  L.control.zoom({ position: 'bottomright' }).addTo(map);
  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap'
  }).addTo(map);

  var markersLayer = L.layerGroup().addTo(map);
  var userLayer = L.layerGroup().addTo(map);
  var markersById = {};
  var programmaticMove = false;
  var moveTimer = null;

  function esc(str) {
    return String(str || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  function formatRp(n) {
    return 'Rp ' + Math.round(Number(n) || 0).toString().replace(/\\B(?=(\\d{3})+(?!\\d))/g, '.');
  }

  function post(payload) {
    if (window.ReactNativeWebView && window.ReactNativeWebView.postMessage) {
      window.ReactNativeWebView.postMessage(JSON.stringify(payload));
    }
  }

  window.unoUpdateMarkers = function(items, selectedId, userLoc) {
    markersLayer.clearLayers();
    markersById = {};

    (items || []).forEach(function(item) {
      var isSel = selectedId === item.id;
      var style = item.marker_style || { color: '#451C27', label_color: '#FFFFFF' };
      var bg = isSel ? '#762F3E' : style.color;
      var fg = isSel ? '#FFFFFF' : style.label_color;
      var kPrice = Math.round((Number(item.price_per_day) || 0) / 1000);

      var icon = L.divIcon({
        className: 'uno-div-marker',
        iconSize: [78, 30],
        iconAnchor: [39, 30],
        popupAnchor: [0, -28],
        html: '<div class="uno-pill" style="background:' + esc(bg) + ';color:' + esc(fg) + ';">Rp' + kPrice + 'k</div>'
      });

      var distLine = item.distance_label ? '<div style="font-size:11px;font-weight:700;color:#451C27;background:#FAF6F0;border:1px solid #C58C83;padding:2px 6px;border-radius:5px;display:inline-block;margin-bottom:4px;">' + esc(item.distance_label) + ' away</div>' : '';
      var popupHtml = '<div style="width:196px;">' +
        '<img src="' + esc(item.image_url) + '" style="width:100%;height:94px;object-fit:cover;border-radius:8px;margin-bottom:6px;display:block;background:#F2EADF;" />' +
        distLine +
        '<div style="font-size:10px;font-weight:700;color:#666;text-transform:uppercase;">' + esc(item.category ? item.category.name : 'Item') + '</div>' +
        '<div style="font-size:13px;font-weight:800;margin:2px 0;">' + esc(item.title) + '</div>' +
        '<div style="font-size:11px;color:#555;margin-bottom:6px;">' + esc(item.owner ? item.owner.name : 'Owner') + ' &bull; ' + (item.status === 'available' ? 'Available' : 'Unavailable') + '</div>' +
        '<div style="display:flex;justify-content:space-between;align-items:center;gap:6px;">' +
          '<strong style="font-size:12px;">' + formatRp(item.price_per_day) + '/d</strong>' +
          '<button type="button" class="uno-popup-btn" onclick="window.unoOpenDetail(' + item.id + ')">View Details</button>' +
        '</div>' +
      '</div>';

      var m = L.marker([item.latitude, item.longitude], { icon: icon }).bindPopup(popupHtml);
      m.on('click', function() {
        post({ type: 'markerPress', itemId: item.id });
      });
      m.addTo(markersLayer);
      markersById[item.id] = m;
    });

    userLayer.clearLayers();
    if (userLoc && typeof userLoc.latitude === 'number') {
      var uIcon = L.divIcon({
        className: 'uno-user-marker',
        iconSize: [20, 20],
        iconAnchor: [10, 10],
        html: '<div style="width:20px;height:20px;border-radius:50%;background:#451C27;border:3px solid #C58C83;box-shadow:0 0 0 6px rgba(197,140,131,0.42);"></div>'
      });
      L.marker([userLoc.latitude, userLoc.longitude], { icon: uIcon }).addTo(userLayer);
    }

    if (selectedId && markersById[selectedId]) {
      markersById[selectedId].openPopup();
    }
  };

  window.unoSetView = function(lat, lng, zoom) {
    programmaticMove = true;
    map.setView([lat, lng], zoom || 13, { animate: true });
    setTimeout(function() { programmaticMove = false; }, 350);
  };

  window.unoOpenDetail = function(id) {
    post({ type: 'openDetail', itemId: id });
  };

  map.on('moveend', function() {
    if (programmaticMove) return;
    clearTimeout(moveTimer);
    moveTimer = setTimeout(function() {
      var b = map.getBounds();
      post({
        type: 'regionChange',
        bounds: {
          north: b.getNorth(),
          south: b.getSouth(),
          east: b.getEast(),
          west: b.getWest()
        }
      });
    }, 320);
  });
</script>
</body>
</html>`;

export function LeafletMapView({
  items,
  selectedItemId,
  center,
  userLocation,
  onSelectMarker,
  onOpenItemDetail,
  onRegionChangeEnd,
}: LeafletMapViewProps) {
  const webViewRef = useRef<WebViewHandle>(null);
  const readyRef = useRef(false);

  const htmlSource = useMemo(() => ({ html: LEAFLET_HTML }), []);

  useEffect(() => {
    if (!readyRef.current || !webViewRef.current) return;
    const payloadItems = JSON.stringify(items);
    const payloadUser = JSON.stringify(userLocation);
    const selectedJson = JSON.stringify(selectedItemId);
    webViewRef.current.injectJavaScript(
      `window.unoUpdateMarkers(${payloadItems}, ${selectedJson}, ${payloadUser}); true;`
    );
  }, [items, selectedItemId, userLocation]);

  useEffect(() => {
    if (!readyRef.current || !webViewRef.current) return;
    webViewRef.current.injectJavaScript(
      `window.unoSetView(${center.latitude}, ${center.longitude}, ${selectedItemId ? 14 : 12}); true;`
    );
  }, [center.latitude, center.longitude, selectedItemId]);

  const handleMessage = (event: WebViewMessageEvent) => {
    try {
      const msg = JSON.parse(event.nativeEvent.data) as
        | { type: 'markerPress'; itemId: number }
        | { type: 'openDetail'; itemId: number }
        | { type: 'regionChange'; bounds: MapRegionBounds };

      if (msg.type === 'markerPress') {
        onSelectMarker(msg.itemId);
      } else if (msg.type === 'openDetail') {
        onOpenItemDetail(msg.itemId);
      } else if (msg.type === 'regionChange' && onRegionChangeEnd) {
        onRegionChangeEnd(msg.bounds);
      }
    } catch {
      // Ignore malformed bridge payloads
    }
  };

  if (Platform.OS === 'web') {
    return (
      <View style={styles.webFallback}>
        <Text style={styles.webFallbackTitle}>Interactive Leaflet Map runs natively inside Expo Android & iOS</Text>
        <Text style={styles.webFallbackSub}>
          Switch to List View above or open the web browser view at /maps.
        </Text>
      </View>
    );
  }

  return (
    <NativeWebView
      ref={webViewRef}
      source={htmlSource}
      originWhitelist={['*']}
      javaScriptEnabled
      domStorageEnabled
      onLoadEnd={() => {
        readyRef.current = true;
        if (!webViewRef.current) return;
        const payloadItems = JSON.stringify(items);
        const payloadUser = JSON.stringify(userLocation);
        const selectedJson = JSON.stringify(selectedItemId);
        webViewRef.current.injectJavaScript(
          `window.unoSetView(${center.latitude}, ${center.longitude}, ${selectedItemId ? 14 : 12}); window.unoUpdateMarkers(${payloadItems}, ${selectedJson}, ${payloadUser}); true;`
        );
      }}
      onMessage={handleMessage}
      style={styles.webview}
    />
  );
}

const styles = StyleSheet.create({
  webview: {
    flex: 1,
    backgroundColor: UnoPalette.surfaceMuted,
  },
  webFallback: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
    padding: 24,
    backgroundColor: UnoPalette.surfaceMuted,
    gap: 8,
  },
  webFallbackTitle: {
    fontSize: 15,
    fontWeight: '800',
    color: UnoPalette.dark,
    textAlign: 'center',
  },
  webFallbackSub: {
    fontSize: 13,
    color: UnoPalette.textSecondary,
    textAlign: 'center',
  },
});
