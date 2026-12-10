<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Complaint extends Model
{
    public const CATEGORIES = [
        'damaged_item' => 'Damaged Item',
        'lost_item' => 'Lost Item',
        'owner_unresponsive' => 'Owner Unresponsive',
        'renter_not_returned' => 'Renter Does Not Return Item',
        'inaccurate_info' => 'Inaccurate Item Information',
        'payment_problem' => 'Payment Problem',
        'user_violation' => 'User Violation',
        'other' => 'Other',
    ];

    protected $fillable = [
        'complaint_code',
        'booking_id',
        'reporter_id',
        'reported_user_id',
        'category',
        'subject',
        'description',
        'estimated_cost',
        'status',
        'resolution_notes',
        'internal_notes',
        'resolved_by',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'estimated_cost' => 'decimal:2',
            'resolved_at' => 'datetime',
        ];
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst(str_replace('_', ' ', (string) $this->category));
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function reportedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_user_id');
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ComplaintAttachment::class);
    }
}
