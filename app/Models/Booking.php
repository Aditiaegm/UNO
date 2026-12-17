<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'item_id',
        'renter_id',
        'owner_id',
        'start_date',
        'end_date',
        'total_days',
        'price_per_day',
        'estimated_total',
        'deposit_amount',
        'status',
        'notes',
        'payment_proof_path',
        'payment_proof_notes',
        'payment_verified_at',
        'payment_verified_by',
        'before_condition_photo_path',
        'before_condition_notes',
        'after_condition_photo_path',
        'after_condition_notes',
        'rejection_reason',
        'cancellation_reason',
        'owner_deadline_at',
        'approved_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'price_per_day' => 'decimal:2',
            'estimated_total' => 'decimal:2',
            'deposit_amount' => 'decimal:2',
            'owner_deadline_at' => 'datetime',
            'approved_at' => 'datetime',
            'completed_at' => 'datetime',
            'payment_verified_at' => 'datetime',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class)->withTrashed();
    }

    public function renter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'renter_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }

    public function damageReports(): HasMany
    {
        return $this->hasMany(DamageReport::class);
    }
}
