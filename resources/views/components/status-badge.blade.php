@props(['status'])

@php
    $map = [
        'pending' => 'background-color: rgba(212, 154, 85, 0.18); color: #84581F; border: 1px solid rgba(212, 154, 85, 0.35);',
        'under_review' => 'background-color: rgba(113, 137, 165, 0.18); color: #3D5570; border: 1px solid rgba(113, 137, 165, 0.35);',
        'draft' => 'background-color: rgba(139, 133, 135, 0.14); color: #575153;',
        'approved' => 'background-color: rgba(57, 134, 107, 0.15); color: #26634D; border: 1px solid rgba(57, 134, 107, 0.30);',
        'active' => 'background-color: #451C27; color: #FFFFFF;',
        'completed' => 'background-color: rgba(57, 134, 107, 0.15); color: #26634D; border: 1px solid rgba(57, 134, 107, 0.30);',
        'rejected' => 'background-color: rgba(185, 74, 86, 0.14); color: #8E2C37; border: 1px solid rgba(185, 74, 86, 0.30);',
        'cancelled' => 'background-color: rgba(139, 133, 135, 0.16); color: #575153;',
        'expired' => 'background-color: rgba(139, 133, 135, 0.16); color: #575153;',
        'available' => 'background-color: #762F3E; color: #FFFFFF;',
        'unavailable' => 'background-color: rgba(139, 133, 135, 0.16); color: #575153;',
        'suspended' => 'background-color: rgba(185, 74, 86, 0.14); color: #8E2C37;',
        'banned' => 'background-color: rgba(185, 74, 86, 0.14); color: #8E2C37;',
        'deleted' => 'background-color: rgba(185, 74, 86, 0.14); color: #8E2C37;',
        'open' => 'background-color: rgba(212, 154, 85, 0.18); color: #84581F; border: 1px solid rgba(212, 154, 85, 0.35);',
        'resolved' => 'background-color: rgba(57, 134, 107, 0.15); color: #26634D;',
        'dismissed' => 'background-color: rgba(185, 74, 86, 0.14); color: #8E2C37;',
    ];
    $labels = [
        'open' => 'Pending',
        'dismissed' => 'Rejected',
    ];
    $style = $map[$status] ?? 'background-color: rgba(139, 133, 135, 0.16); color: #575153;';
    $label = $labels[$status] ?? ucfirst(str_replace('_', ' ', $status));
@endphp

<span class="badge rounded-pill px-3 py-1 fw-semibold" style="{{ $style }} font-size: 0.71rem;">
    {{ $label }}
</span>
