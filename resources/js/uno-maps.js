import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function formatRupiah(amount) {
    const num = Math.round(Number(amount) || 0);
    return 'Rp ' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function categoryGlyphSvg(glyph, color) {
    const stroke = escapeHtml(color || '#1F1F1F');
    switch (glyph) {
        case 'camera':
            return `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="${stroke}" stroke-width="2.2"><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/></svg>`;
        case 'cpu':
            return `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="${stroke}" stroke-width="2.2"><rect x="5" y="5" width="14" height="14" rx="2"/><rect x="9" y="9" width="6" height="6"/><path d="M9 1v4M15 1v4M9 19v4M15 19v4M1 9h4M1 15h4M19 9h4M19 15h4"/></svg>`;
        case 'tent':
            return `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="${stroke}" stroke-width="2.2"><path d="M3.5 21 14 3"/><path d="M20.5 21 10 3"/><path d="M15.5 21 12 15l-3.5 6"/><path d="M2 21h20"/></svg>`;
        case 'wrench':
            return `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="${stroke}" stroke-width="2.2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>`;
        default:
            return `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="${stroke}" stroke-width="2.2"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/></svg>`;
    }
}

function createCategoryMarkerIcon(item, isHighlighted = false) {
    const style = item.marker_style || { color: '#451C27', label_color: '#FFFFFF', glyph: 'package' };
    const bg = isHighlighted ? '#762F3E' : style.color;
    const fg = isHighlighted ? '#FFFFFF' : style.label_color;
    const ring = isHighlighted
        ? '0 0 0 4px rgba(197, 140, 131, 0.45), 0 8px 18px rgba(41, 35, 38, 0.28)'
        : '0 4px 12px rgba(41, 35, 38, 0.24)';
    const priceK = Math.round((Number(item.price_per_day) || 0) / 1000);

    return L.divIcon({
        className: 'uno-map-div-icon',
        iconSize: [94, 34],
        iconAnchor: [47, 34],
        popupAnchor: [0, -32],
        html: `<div style="display:inline-flex;align-items:center;gap:5px;padding:5px 9px;border-radius:999px;background:${escapeHtml(bg)};color:${escapeHtml(fg)};border:1.5px solid #451C27;box-shadow:${ring};font-family:'Space Grotesk',sans-serif;font-size:11px;font-weight:700;white-space:nowrap;">
            ${categoryGlyphSvg(style.glyph, fg)}
            <span>Rp${priceK}k</span>
        </div>`,
    });
}

function createUserLocationIcon() {
    return L.divIcon({
        className: 'uno-user-pin',
        iconSize: [22, 22],
        iconAnchor: [11, 11],
        html: `<div style="width:22px;height:22px;border-radius:50%;background:#451C27;border:3px solid #C58C83;box-shadow:0 0 0 6px rgba(197,140,131,0.4);"></div>`,
    });
}

function buildPopupHtml(item) {
    const img = escapeHtml(item.image_url);
    const title = escapeHtml(item.title);
    const category = escapeHtml(item.category?.name || 'Equipment');
    const ownerName = escapeHtml(item.owner?.name || 'Owner');
    const pickup = escapeHtml(item.pickup_location || item.location_city || 'Public Pickup Hub');
    const statusLabel = item.status === 'available' ? 'Available' : 'Unavailable';
    const statusBg = item.status === 'available' ? '#E7F5EF' : '#FAF6F0';
    const statusInk = item.status === 'available' ? '#39866B' : '#6C6567';
    const distanceHtml = item.distance_label
        ? `<div style="font-size:11px;font-weight:700;color:#451C27;background:#FAF6F0;border:1px solid #C58C83;padding:2px 7px;border-radius:6px;display:inline-block;margin-bottom:6px;">Approx. ${escapeHtml(item.distance_label)} away</div>`
        : '';

    return `
        <div style="width:236px;font-family:'Inter',sans-serif;color:#292326;">
            <div style="height:122px;border-radius:10px;overflow:hidden;background:#F2EADF;margin-bottom:8px;position:relative;">
                <img src="${img}" alt="${title}" style="width:100%;height:100%;object-fit:cover;display:block;">
                <span style="position:absolute;top:7px;left:7px;background:${statusBg};color:${statusInk};font-size:10px;font-weight:700;padding:2px 7px;border-radius:999px;border:1px solid rgba(41,35,38,0.12);">${statusLabel}</span>
            </div>
            ${distanceHtml}
            <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#762F3E;margin-bottom:2px;">${category}</div>
            <div style="font-size:14px;font-weight:700;line-height:1.28;margin-bottom:4px;">${title}</div>
            <div style="font-size:12px;color:#6C6567;margin-bottom:4px;">Owner: <strong style="color:#292326;">${ownerName}</strong></div>
            <div style="font-size:11px;color:#6C6567;margin-bottom:8px;">Pickup: ${pickup}</div>
            <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;padding-top:8px;border-top:1px solid #E6DCD6;">
                <div>
                    <span style="font-family:'Space Grotesk',sans-serif;font-weight:700;font-size:14px;color:#451C27;">${formatRupiah(item.price_per_day)}</span>
                    <span style="font-size:11px;color:#6C6567;">/day</span>
                </div>
                <a href="${escapeHtml(item.detail_url)}" style="background:#762F3E;color:#FFFFFF;border:1px solid #5D2330;padding:5px 10px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;">View Details</a>
            </div>
        </div>
    `;
}

function initUnoMapsExplore() {
    const root = document.getElementById('unoMapsExploreRoot');
    if (!root) return;

    const mapEl = document.getElementById('unoMapCanvas');
    const listContainer = document.getElementById('unoMapsList');
    const resultsCountEl = document.getElementById('unoMapsCount');
    const stateBannerEl = document.getElementById('unoMapsStateBanner');

    const keywordInput = document.getElementById('mapKeyword');
    const categorySelect = document.getElementById('mapCategory');
    const radiusSelect = document.getElementById('mapRadius');
    const availabilitySelect = document.getElementById('mapAvailability');
    const minPriceInput = document.getElementById('mapMinPrice');
    const maxPriceInput = document.getElementById('mapMaxPrice');
    const searchForm = document.getElementById('unoMapsFilterForm');
    const resetBtn = document.getElementById('unoMapsResetBtn');
    const locateBtn = document.getElementById('unoMapsLocateBtn');
    const syncBoundsToggle = document.getElementById('unoMapsSyncBounds');

    const viewMapBtn = document.getElementById('unoMobileViewMap');
    const viewListBtn = document.getElementById('unoMobileViewList');
    const mapCol = document.getElementById('unoMapsMapCol');
    const listCol = document.getElementById('unoMapsListCol');

    const focusLat = parseFloat(root.dataset.focusLat || '');
    const focusLng = parseFloat(root.dataset.focusLng || '');
    const focusId = root.dataset.focusId ? Number(root.dataset.focusId) : null;
    const hasFocus = !Number.isNaN(focusLat) && !Number.isNaN(focusLng);

    const defaultLat = parseFloat(root.dataset.defaultLat || '-6.3061');
    const defaultLng = parseFloat(root.dataset.defaultLng || '107.3022');
    const defaultZoom = parseInt(root.dataset.defaultZoom || '12', 10);
    const defaultRadius = root.dataset.defaultRadius || '25';

    const map = L.map(mapEl, { zoomControl: true }).setView(
        hasFocus ? [focusLat, focusLng] : [defaultLat, defaultLng],
        hasFocus ? 14 : defaultZoom
    );

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors',
    }).addTo(map);

    let markersLayer = L.layerGroup().addTo(map);
    let userLocationLayer = L.layerGroup().addTo(map);
    let markersById = new Map();
    let currentItems = [];
    let selectedItemId = focusId;
    let userCoords = null;
    let programmaticMove = false;
    let panTimer = null;
    let activeAbort = null;

    function showBanner(type, message) {
        if (!stateBannerEl) return;
        if (!message) {
            stateBannerEl.classList.add('d-none');
            stateBannerEl.textContent = '';
            return;
        }
        stateBannerEl.className = `alert alert-${type} py-2 px-3 small mb-3`;
        stateBannerEl.textContent = message;
        stateBannerEl.classList.remove('d-none');
    }

    function setMobileMode(mode) {
        if (!mapCol || !listCol || !viewMapBtn || !viewListBtn) return;
        if (mode === 'list') {
            mapCol.classList.add('d-none', 'd-lg-block');
            listCol.classList.remove('d-none');
            viewListBtn.classList.add('btn-uno-primary');
            viewListBtn.classList.remove('btn-uno-outline');
            viewMapBtn.classList.remove('btn-uno-primary');
            viewMapBtn.classList.add('btn-uno-outline');
        } else {
            listCol.classList.add('d-none', 'd-lg-block');
            mapCol.classList.remove('d-none');
            viewMapBtn.classList.add('btn-uno-primary');
            viewMapBtn.classList.remove('btn-uno-outline');
            viewListBtn.classList.remove('btn-uno-primary');
            viewListBtn.classList.add('btn-uno-outline');
            setTimeout(() => map.invalidateSize(), 120);
        }
    }

    if (viewMapBtn && viewListBtn) {
        viewMapBtn.addEventListener('click', () => setMobileMode('map'));
        viewListBtn.addEventListener('click', () => setMobileMode('list'));
    }

    function renderListCards(items) {
        if (!listContainer) return;

        if (!items.length) {
            listContainer.innerHTML = `
                <div class="text-center p-4 bg-white bg-opacity-75 rounded-4 border">
                    <div class="fw-bold mb-1">No rental items found in this area</div>
                    <p class="small text-uno-muted mb-3">Try zooming out on the map, increasing the distance radius, or clearing filters.</p>
                    <button type="button" id="unoMapsEmptyReset" class="btn btn-uno-outline btn-sm">Reset All Filters</button>
                </div>
            `;
            const emptyReset = document.getElementById('unoMapsEmptyReset');
            if (emptyReset && resetBtn) {
                emptyReset.addEventListener('click', () => resetBtn.click());
            }
            return;
        }

        listContainer.innerHTML = items.map((item) => {
            const isActive = selectedItemId === item.id;
            const activeStyle = isActive
                ? 'border:2px solid #762F3E;background:#FAF6F0;'
                : '';
            const distTag = item.distance_label
                ? `<span class="badge border" style="font-size:10px;background:rgba(197,140,131,0.22);color:#451C27;border-color:#C58C83 !important;">${escapeHtml(item.distance_label)}</span>`
                : '';
            const statusText = item.status === 'available' ? 'Available' : 'Unavailable';

            return `
                <div class="uno-card p-3 mb-2 uno-map-list-item ${isActive ? 'is-selected' : ''}" data-item-id="${item.id}" style="cursor:pointer;${activeStyle}">
                    <div class="d-flex gap-3 align-items-start">
                        <img src="${escapeHtml(item.image_url)}" alt="${escapeHtml(item.title)}" width="84" height="72" style="width:84px;height:72px;object-fit:cover;border-radius:10px;flex-shrink:0;">
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                <span class="uno-eyebrow text-truncate" style="font-size:10px;">${escapeHtml(item.category?.name || 'Item')}</span>
                                ${distTag}
                            </div>
                            <div class="fw-bold text-dark text-truncate" style="font-size:14px;">${escapeHtml(item.title)}</div>
                            <div class="small text-uno-muted text-truncate mb-2">${escapeHtml(item.pickup_location || item.location_city)}</div>
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <span class="fw-bold" style="font-family:'Space Grotesk',sans-serif;font-size:13px;">${formatRupiah(item.price_per_day)} <small class="fw-normal text-uno-muted">/day</small></span>
                                <a href="${escapeHtml(item.detail_url)}" class="btn btn-uno-outline btn-sm py-1 px-2" style="font-size:11px;" onclick="event.stopPropagation()">View Details</a>
                            </div>
                            <div class="small mt-1" style="font-size:11px;color:#6F6E69;">Owner: ${escapeHtml(item.owner?.name || 'Owner')} &bull; ${statusText}</div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');

        listContainer.querySelectorAll('.uno-map-list-item').forEach((card) => {
            card.addEventListener('click', () => {
                const id = Number(card.getAttribute('data-item-id'));
                focusItemOnMap(id);
            });
        });
    }

    function renderMarkers(items) {
        markersLayer.clearLayers();
        markersById.clear();

        items.forEach((item) => {
            if (typeof item.latitude !== 'number' || typeof item.longitude !== 'number') return;
            const marker = L.marker([item.latitude, item.longitude], {
                icon: createCategoryMarkerIcon(item, selectedItemId === item.id),
            });

            marker.bindPopup(buildPopupHtml(item), { maxWidth: 260 });
            marker.on('click', () => {
                selectedItemId = item.id;
                refreshMarkerHighlight();
                renderListCards(currentItems);
                const targetCard = listContainer?.querySelector(`[data-item-id="${item.id}"]`);
                targetCard?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            });

            marker.addTo(markersLayer);
            markersById.set(item.id, { marker, item });
        });
    }

    function refreshMarkerHighlight() {
        markersById.forEach(({ marker, item }) => {
            marker.setIcon(createCategoryMarkerIcon(item, selectedItemId === item.id));
        });
    }

    function focusItemOnMap(itemId) {
        selectedItemId = itemId;
        refreshMarkerHighlight();
        renderListCards(currentItems);

        const entry = markersById.get(itemId);
        if (!entry) return;

        if (window.innerWidth < 992) {
            setMobileMode('map');
        }

        programmaticMove = true;
        map.setView([entry.item.latitude, entry.item.longitude], Math.max(map.getZoom(), 14), { animate: true });
        setTimeout(() => {
            programmaticMove = false;
            entry.marker.openPopup();
        }, 280);
    }

    async function fetchMapItems({ useBounds = false, fitToResults = false } = {}) {
        if (activeAbort) activeAbort.abort();
        activeAbort = new AbortController();

        if (listContainer && currentItems.length === 0) {
            listContainer.innerHTML = `<div class="p-4 text-center small text-uno-muted">Loading nearby rental items...</div>`;
        }

        const params = new URLSearchParams();
        const kw = keywordInput?.value.trim() || '';
        const cat = categorySelect?.value || '';
        const rad = radiusSelect?.value || '';
        const avail = availabilitySelect?.value || 'available';
        const minP = minPriceInput?.value.trim() || '';
        const maxP = maxPriceInput?.value.trim() || '';

        if (kw) params.set('keyword', kw);
        if (cat) params.set('category', cat);
        if (avail) params.set('availability', avail);
        if (minP) params.set('min_price', minP);
        if (maxP) params.set('max_price', maxP);

        let endpoint = '/api/maps/items';
        if (userCoords) {
            params.set('latitude', String(userCoords.lat));
            params.set('longitude', String(userCoords.lng));
            if (rad) {
                params.set('radius', rad);
                if (!useBounds) {
                    endpoint = '/api/maps/items/nearby';
                }
            }
        } else if (rad && !kw && !hasFocus && !useBounds) {
            params.set('latitude', String(defaultLat));
            params.set('longitude', String(defaultLng));
            params.set('radius', rad);
        }

        if (useBounds && syncBoundsToggle?.checked) {
            const b = map.getBounds();
            params.set('north', String(b.getNorth()));
            params.set('south', String(b.getSouth()));
            params.set('east', String(b.getEast()));
            params.set('west', String(b.getWest()));
        }

        try {
            const response = await fetch(`${endpoint}?${params.toString()}`, {
                headers: { Accept: 'application/json' },
                signal: activeAbort.signal,
            });

            if (!response.ok) {
                throw new Error('Could not retrieve map listings.');
            }

            const payload = await response.json();
            currentItems = payload.data || [];

            if (resultsCountEl) {
                resultsCountEl.textContent = `${currentItems.length} item${currentItems.length === 1 ? '' : 's'} shown`;
            }

            renderMarkers(currentItems);
            renderListCards(currentItems);
            showBanner(null, '');

            if (selectedItemId && markersById.has(selectedItemId) && fitToResults) {
                focusItemOnMap(selectedItemId);
            } else if (fitToResults && currentItems.length > 0 && !hasFocus) {
                const coords = currentItems.map((i) => [i.latitude, i.longitude]);
                if (userCoords) coords.push([userCoords.lat, userCoords.lng]);
                programmaticMove = true;
                map.fitBounds(coords, { padding: [36, 36], maxZoom: 14 });
                setTimeout(() => { programmaticMove = false; }, 350);
            }
        } catch (err) {
            if (err.name === 'AbortError') return;
            showBanner('danger', err.message || 'Unable to load map items.');
        }
    }

    if (searchForm) {
        searchForm.addEventListener('submit', (e) => {
            e.preventDefault();
            if (keywordInput?.value.trim() && !userCoords && radiusSelect && radiusSelect.value === defaultRadius) {
                radiusSelect.value = '';
            }
            void fetchMapItems({ useBounds: false, fitToResults: true });
        });
    }

    [categorySelect, radiusSelect, availabilitySelect].forEach((sel) => {
        sel?.addEventListener('change', () => {
            void fetchMapItems({ useBounds: false, fitToResults: !userCoords });
        });
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            if (keywordInput) keywordInput.value = '';
            if (categorySelect) categorySelect.value = '';
            if (radiusSelect) radiusSelect.value = defaultRadius;
            if (availabilitySelect) availabilitySelect.value = 'available';
            if (minPriceInput) minPriceInput.value = '';
            if (maxPriceInput) maxPriceInput.value = '';
            selectedItemId = null;
            if (!userCoords) {
                programmaticMove = true;
                map.setView([defaultLat, defaultLng], defaultZoom, { animate: true });
                setTimeout(() => { programmaticMove = false; }, 350);
            }
            void fetchMapItems({ useBounds: false, fitToResults: true });
        });
    }

    if (locateBtn) {
        locateBtn.addEventListener('click', () => {
            if (!navigator.geolocation) {
                showBanner('warning', 'Geolocation is not supported by your browser. Use the keyword search to pick a city.');
                return;
            }

            locateBtn.disabled = true;
            showBanner('light', 'Requesting your current location...');

            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    locateBtn.disabled = false;
                    userCoords = { lat: pos.coords.latitude, lng: pos.coords.longitude };
                    userLocationLayer.clearLayers();
                    L.marker([userCoords.lat, userCoords.lng], { icon: createUserLocationIcon() })
                        .bindPopup('<strong>Your Current Location</strong>')
                        .addTo(userLocationLayer);

                    if (radiusSelect && !radiusSelect.value) {
                        radiusSelect.value = '10';
                    }

                    programmaticMove = true;
                    map.setView([userCoords.lat, userCoords.lng], 13, { animate: true });
                    setTimeout(() => { programmaticMove = false; }, 350);

                    showBanner('success', 'Centered on your current location. Showing approximate distances in km.');
                    void fetchMapItems({ useBounds: false, fitToResults: false });
                },
                () => {
                    locateBtn.disabled = false;
                    showBanner('warning', 'Location permission denied. You can still search by city name or drag the map directly.');
                },
                { enableHighAccuracy: false, timeout: 10000 }
            );
        });
    }

    map.on('moveend', () => {
        if (programmaticMove || !syncBoundsToggle?.checked) return;
        clearTimeout(panTimer);
        panTimer = setTimeout(() => {
            void fetchMapItems({ useBounds: true, fitToResults: false });
        }, 280);
    });

    void fetchMapItems({ useBounds: false, fitToResults: true });
}

function initOwnerLocationPicker() {
    document.querySelectorAll('[data-uno-location-picker]').forEach((container) => {
        const mapBox = container.querySelector('[data-picker-map]');
        const latInput = container.querySelector('[data-picker-lat]');
        const lngInput = container.querySelector('[data-picker-lng]');
        const pickupInput = container.querySelector('[data-picker-pickup]');
        const descInput = container.querySelector('[data-picker-desc]');
        const cityInput = document.querySelector('input[name="location_city"]');
        const locateBtn = container.querySelector('[data-picker-locate]');
        const apiSaveBtn = container.querySelector('[data-picker-api-save]');
        const statusEl = container.querySelector('[data-picker-status]');
        const coordsBadge = container.querySelector('[data-picker-coords-label]');

        if (!mapBox || !latInput || !lngInput) return;

        const savedLat = parseFloat(latInput.value);
        const savedLng = parseFloat(lngInput.value);
        const hasSaved = !Number.isNaN(savedLat) && !Number.isNaN(savedLng);

        const defaultLat = parseFloat(container.getAttribute('data-default-lat') || '-6.3061');
        const defaultLng = parseFloat(container.getAttribute('data-default-lng') || '107.3022');
        const defaultZoom = parseInt(container.getAttribute('data-default-zoom') || '12', 10);

        const initialLat = hasSaved ? savedLat : defaultLat;
        const initialLng = hasSaved ? savedLng : defaultLng;

        const map = L.map(mapBox, { zoomControl: true }).setView([initialLat, initialLng], hasSaved ? 14 : defaultZoom);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors',
        }).addTo(map);

        const pinIcon = L.divIcon({
            className: 'uno-owner-pin',
            iconSize: [28, 28],
            iconAnchor: [14, 14],
            html: `<div style="width:28px;height:28px;border-radius:50%;background:#762F3E;border:3px solid #F2EADF;box-shadow:0 0 0 4px rgba(197,140,131,0.45), 0 6px 14px rgba(41,35,38,0.28);"></div>`,
        });

        let marker = null;

        function setCoordinates(lat, lng, shouldCenter = false) {
            const cleanLat = Number(lat.toFixed(7));
            const cleanLng = Number(lng.toFixed(7));
            latInput.value = String(cleanLat);
            lngInput.value = String(cleanLng);

            if (coordsBadge) {
                coordsBadge.textContent = `Pinned: ${cleanLat.toFixed(5)}, ${cleanLng.toFixed(5)}`;
            }

            if (!marker) {
                marker = L.marker([cleanLat, cleanLng], { draggable: true, icon: pinIcon }).addTo(map);
                marker.on('dragend', () => {
                    const pos = marker.getLatLng();
                    setCoordinates(pos.lat, pos.lng, false);
                });
            } else {
                marker.setLatLng([cleanLat, cleanLng]);
            }

            if (shouldCenter) {
                map.setView([cleanLat, cleanLng], 14, { animate: true });
            }
        }

        if (hasSaved) {
            setCoordinates(initialLat, initialLng, false);
        }

        map.on('click', (e) => {
            setCoordinates(e.latlng.lat, e.latlng.lng, false);
        });

        container.querySelectorAll('[data-city-preset]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const lat = parseFloat(btn.getAttribute('data-lat'));
                const lng = parseFloat(btn.getAttribute('data-lng'));
                const label = btn.getAttribute('data-label') || '';
                const city = btn.getAttribute('data-city') || '';
                setCoordinates(lat, lng, true);
                if (pickupInput && !pickupInput.value.trim()) {
                    pickupInput.value = label;
                }
                if (cityInput && !cityInput.value.trim()) {
                    cityInput.value = city;
                }
            });
        });

        if (locateBtn) {
            locateBtn.addEventListener('click', () => {
                if (!navigator.geolocation) {
                    if (statusEl) statusEl.textContent = 'Browser geolocation unavailable. Click map or choose a city hub.';
                    return;
                }
                locateBtn.disabled = true;
                if (statusEl) statusEl.textContent = 'Detecting current position...';

                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        locateBtn.disabled = false;
                        setCoordinates(pos.coords.latitude, pos.coords.longitude, true);
                        if (statusEl) statusEl.textContent = 'Map pin set near your position. Drag marker to adjust to a public pickup hub.';
                    },
                    () => {
                        locateBtn.disabled = false;
                        if (statusEl) statusEl.textContent = 'Location permission denied. Click on the map to set a public pickup spot.';
                    },
                    { enableHighAccuracy: false, timeout: 10000 }
                );
            });
        }

        if (apiSaveBtn) {
            apiSaveBtn.addEventListener('click', async () => {
                const endpoint = apiSaveBtn.getAttribute('data-endpoint');
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                if (!endpoint) return;

                if (!latInput.value || !lngInput.value || !pickupInput?.value.trim()) {
                    if (statusEl) {
                        statusEl.className = 'small text-danger mt-2';
                        statusEl.textContent = 'Pin a map spot and enter a public pickup landmark first.';
                    }
                    return;
                }

                apiSaveBtn.disabled = true;
                try {
                    const res = await fetch(endpoint, {
                        method: 'PUT',
                        headers: {
                            Accept: 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': token,
                        },
                        body: JSON.stringify({
                            latitude: parseFloat(latInput.value),
                            longitude: parseFloat(lngInput.value),
                            pickup_location: pickupInput.value.trim(),
                            location_description: descInput?.value.trim() || null,
                            location_city: cityInput?.value.trim() || null,
                        }),
                    });
                    const payload = await res.json();
                    if (!res.ok) {
                        throw new Error(payload.message || 'Could not update location.');
                    }
                    if (statusEl) {
                        statusEl.className = 'small text-success fw-semibold mt-2';
                        statusEl.textContent = payload.message || 'Public pickup location saved.';
                    }
                } catch (err) {
                    if (statusEl) {
                        statusEl.className = 'small text-danger mt-2';
                        statusEl.textContent = err.message || 'Failed to save location.';
                    }
                } finally {
                    apiSaveBtn.disabled = false;
                }
            });
        }

        setTimeout(() => map.invalidateSize(), 200);
    });
}

async function initHomePreviewAndNearby() {
    const previewEl = document.getElementById('unoHomePreviewMap');
    if (previewEl) {
        const defaultLat = parseFloat(previewEl.dataset.defaultLat || '-6.3061');
        const defaultLng = parseFloat(previewEl.dataset.defaultLng || '107.3022');
        const defaultZoom = parseInt(previewEl.dataset.defaultZoom || '12', 10);
        const defaultRadius = previewEl.dataset.defaultRadius || '25';

        const previewMap = L.map(previewEl, {
            zoomControl: true,
            scrollWheelZoom: false,
        }).setView([defaultLat, defaultLng], defaultZoom);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; OpenStreetMap contributors',
        }).addTo(previewMap);

        try {
            const res = await fetch(`/api/maps/items?availability=available&latitude=${defaultLat}&longitude=${defaultLng}&radius=${defaultRadius}`, { headers: { Accept: 'application/json' } });
            if (res.ok) {
                const json = await res.json();
                const items = Array.isArray(json.data) ? json.data : (Array.isArray(json.items) ? json.items : []);
                const coords = [];
                items.slice(0, 15).forEach((item) => {
                    if (item.latitude && item.longitude) {
                        const lat = Number(item.latitude);
                        const lng = Number(item.longitude);
                        coords.push([lat, lng]);
                        L.marker([lat, lng], { icon: createCategoryMarkerIcon(item, false) })
                            .bindPopup(buildPopupHtml(item), { maxWidth: 260 })
                            .addTo(previewMap);
                    }
                });
                if (coords.length > 1) {
                    previewMap.fitBounds(coords, { padding: [24, 24], maxZoom: 13 });
                } else if (coords.length === 1) {
                    previewMap.setView(coords[0], 13);
                }
            }
        } catch {
            // Preserve static OpenStreetMap tile view if API fetch fails
        }
        setTimeout(() => previewMap.invalidateSize(), 250);
    }

    const locateBtn = document.getElementById('homeLocateNearbyBtn');
    const resultsBox = document.getElementById('homeNearbyResults');
    if (locateBtn && resultsBox) {
        locateBtn.addEventListener('click', () => {
            if (!navigator.geolocation) {
                resultsBox.innerHTML = '<span class="text-danger">Browser geolocation is unavailable. Choose a Karawang hub above or open U.N.O Maps.</span>';
                return;
            }
            locateBtn.disabled = true;
            resultsBox.innerHTML = 'Calculating nearest approved pickup hubs...';

            navigator.geolocation.getCurrentPosition(
                async (pos) => {
                    try {
                        const lat = pos.coords.latitude;
                        const lng = pos.coords.longitude;
                        const res = await fetch(`/api/maps/items/nearby?latitude=${lat}&longitude=${lng}&radius=50`, {
                            headers: { Accept: 'application/json' },
                        });
                        const json = await res.json();
                        const items = Array.isArray(json.data) ? json.data : (Array.isArray(json.items) ? json.items : []);
                        if (!items.length) {
                            resultsBox.innerHTML = 'No listings within 50 km of your GPS position yet. Try exploring all cities on U.N.O Maps.';
                        } else {
                            resultsBox.innerHTML = items.slice(0, 3).map((item) => `
                                <div class="d-flex justify-content-between align-items-center py-1 border-bottom" style="border-color: var(--uno-border) !important;">
                                    <a href="${escapeHtml(item.detail_url)}" class="fw-semibold text-dark text-decoration-none text-truncate me-2">${escapeHtml(item.title)}</a>
                                    <span class="badge rounded-pill flex-shrink-0" style="background: var(--uno-rose-soft); color: var(--uno-oxblood);">${escapeHtml(item.distance_label || 'Nearby')}</span>
                                </div>
                            `).join('');
                        }
                    } catch {
                        resultsBox.innerHTML = 'Unable to load nearby rentals right now. Open U.N.O Maps directly.';
                    } finally {
                        locateBtn.disabled = false;
                    }
                },
                () => {
                    locateBtn.disabled = false;
                    resultsBox.innerHTML = 'Location access was declined. Select any city pill above to browse items.';
                },
                { enableHighAccuracy: false, timeout: 10000 }
            );
        });
    }
}

function bootMapsModules() {
    initUnoMapsExplore();
    initOwnerLocationPicker();
    initHomePreviewAndNearby();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootMapsModules);
} else {
    bootMapsModules();
}
