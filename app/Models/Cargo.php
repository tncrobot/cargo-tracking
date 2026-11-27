<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cargo extends Model
{
    protected $fillable = [
        'tracking_number',
        'sender_name',
        'sender_contact',
        'receiver_name',
        'receiver_contact',
        'origin',
        'destination',
        'cargo_type',
        'weight',
        'shipping_fee',
        'status',
        'estimated_delivery',
    ];

    protected $casts = [
        'weight' => 'decimal:2',
        'shipping_fee' => 'decimal:2',
        'estimated_delivery' => 'date',
    ];

    public function histories(): HasMany
    {
        return $this->hasMany(CargoHistory::class);
    }
}