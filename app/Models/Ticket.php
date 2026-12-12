<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    protected $fillable = [
        'order_id', 'participant_name', 'participant_phone', 'gender', 'zone', 'session',
        'ticket_code', 'qr_token', 'status', 'checked_in_at',
    ];

    protected $casts = ['checked_in_at' => 'datetime'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function getParticipantNameAttribute($value): string
    {
        return $value ?: ($this->order?->name ?? '-');
    }

    public function getZoneLabelAttribute(): string
    {
        return $this->zone ?: ($this->gender ?: '-');
    }
}
