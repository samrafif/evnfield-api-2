<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'user_id',
        'ticket_nonce',
        'is_inside',
        'last_checkin',
        'last_checkout',
    ];

    protected $casts = [
        'is_inside' => 'boolean',
        'last_checkin' => 'datetime',
        'last_checkout' => 'datetime',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
