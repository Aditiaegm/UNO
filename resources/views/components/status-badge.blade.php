@props(['status'])

@php
    $map = [
        'pending' => 'background-color: rgba(245, 230, 66, 0.55); color: #1F1F1F; border: 1px solid rgba(31,31,31,0.14);',
        'under_review' => 'background-color: rgba(245, 230, 66, 0.55); color: #1F1F1F; border: 1px solid rgba(31,31,31,0.14);',
        'draft' => 'background-color: rgba(111, 110, 105, 0.14); color: #55544F;',
        'approved' => 'background-color: rgba(60, 141, 90, 0.16); color: #24683D;',
        'active' => 'background-color: #1F1F1F; color: #F5E642;',
        'completed' => 'background-color: rgba(60, 141, 90, 0.16); color: #24683D;',
        'rejected' => 'background-color: rgba(229, 72, 63, 0.16); color: #B42B23;',
        'cancelled' => 'background-color: rgba(111, 110, 105, 0.14); color: #55544F;',
        'expired' => 'background-color: rgba(111, 110, 105, 0.14); color: #55544F;',
        'available' => 'background-color: #F5E642; color: #1F1F1F; border: 1px solid rgba(31,31,31,0.14);',
        'unavailable' => 'background-color: rgba(111, 110, 105, 0.14); color: #55544F;',
        'suspended' => 'background-color: rgba(229, 72, 63, 0.16); color: #B42B23;',
        'banned' => 'background-color: rgba(229, 72, 63, 0.16); color: #B42B23;',
        'deleted' => 'background-color: rgba(229, 72, 63, 0.16); color: #B42B23;',
        'open' => 'background-color: rgba(245, 230, 66, 0.55); color: #1F1F1F; border: 1px solid rgba(31,31,31,0.14);',
        'resolved' => 'background-color: rgba(60, 141, 90, 0.16); color: #24683D;',
        'dismissed' => 'background-color: rgba(229, 72, 63, 0.16); color: #B42B23;',
    ];
    $labels = [
        'open' => 'Pending',
        'dismissed' => 'Rejected',
    ];
    $style = $map[$status] ?? 'background-color: rgba(111, 110, 105, 0.14); color: #55544F;';
    $label = $labels[$status] ?? ucfirst(str_replace('_', ' ', $status));
@endphp

<span class="badge rounded-pill px-3 py-1 fw-semibold" style="{{ $style }} font-size: 0.71rem;">
    {{ $label }}
</span>
