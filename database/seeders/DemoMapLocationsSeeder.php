<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class DemoMapLocationsSeeder extends Seeder
{
    /**
     * Assign configurable public hub coordinates around Karawang (and optional expansion cities)
     * to seeded items without overwriting manually customized coordinates.
     */
    public function run(): void
    {
        $configuredHubs = collect(config('marketplace.area_hubs', []))
            ->keyBy(fn (array $hub) => strtolower(trim((string) ($hub['key'] ?? $hub['city'] ?? ''))));

        $fallbackHub = $configuredHubs->get('karawang barat') ?? [
            'city' => 'Karawang Barat',
            'label' => 'Alun-Alun Karawang Public Hub, Karawang Barat',
            'desc' => 'Demo public handover near Alun-Alun Karawang plaza.',
            'lat' => -6.3054,
            'lng' => 107.2994,
        ];

        $expansionHubs = [
            'bandung' => [
                'city' => 'Bandung',
                'label' => 'Dago / Ir. H. Juanda Public Hub, Bandung',
                'desc' => 'Handover at Taman Cikapayang public corner.',
                'lat' => -6.8981,
                'lng' => 107.6128,
            ],
            'jakarta selatan' => [
                'city' => 'Jakarta Selatan',
                'label' => 'Kemang Raya Public Hub, Jakarta Selatan',
                'desc' => 'Meet at Kemang Village main plaza lobby area.',
                'lat' => -6.2608,
                'lng' => 106.8130,
            ],
        ];

        $items = Item::withTrashed()->orderBy('id')->get();

        foreach ($items as $index => $item) {
            if ($item->latitude !== null && $item->longitude !== null && ! empty($item->pickup_location)) {
                continue;
            }

            $cityKey = strtolower(trim($item->location_city ?? 'karawang barat'));
            $hub = $configuredHubs->get($cityKey) ?? $expansionHubs[$cityKey] ?? $fallbackHub;

            $useAlt = ($index % 2 === 1) && ! empty($hub['alt_label']);
            $lat = $useAlt ? $hub['alt_lat'] : $hub['lat'];
            $lng = $useAlt ? $hub['alt_lng'] : $hub['lng'];
            $label = $useAlt ? $hub['alt_label'] : $hub['label'];
            $desc = $useAlt ? $hub['alt_desc'] : $hub['desc'];

            // Subtle deterministic scatter (~140m-350m) so pins within one hub stay visually distinct
            $latOffset = (($index % 5) - 2) * 0.0014;
            $lngOffset = ((($index + 2) % 5) - 2) * 0.0016;

            $item->update([
                'location_city' => $item->location_city ?: ($hub['city'] ?? 'Karawang Barat'),
                'latitude' => round($lat + $latOffset, 6),
                'longitude' => round($lng + $lngOffset, 6),
                'pickup_location' => $label,
                'location_description' => $desc,
            ]);
        }
    }
}
