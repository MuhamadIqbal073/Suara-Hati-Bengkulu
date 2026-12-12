<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = ['name', 'description', 'event_date', 'venue', 'location'];

    protected $casts = ['event_date' => 'datetime'];

    public function ticketTypes(): HasMany
    {
        return $this->hasMany(TicketType::class);
    }
}
