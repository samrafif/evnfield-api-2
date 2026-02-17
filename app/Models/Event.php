<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'organizer_id',
        'venue_id',
        'title',
        'description',
        'status',
        'capacity',
        'current_attendees',
        'start_time',
        'end_time',
        'image_url',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'capacity' => 'integer',
        'current_attendees' => 'integer',
    ];

    public function organizer()
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function isFull(): bool
    {
        return $this->current_attendees >= $this->capacity;
    }

    public function hasStarted(): bool
    {
        return Carbon::now()->gte($this->start_time);
    }

    public function hasEnded(): bool
    {
        return Carbon::now()->gte($this->end_time);
    }

    public function isOngoing(): bool
    {
        return $this->hasStarted() && !$this->hasEnded();
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_time', '>', Carbon::now());
    }
}
