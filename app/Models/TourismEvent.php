<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourismEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'destination_id',
        'stakeholder_id',
        'title',
        'description',
        'start_date',
        'end_date',
        'location',
        'status',
        'expected_participants',
        'actual_participants',
        'outcomes',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function stakeholder()
    {
        return $this->belongsTo(User::class, 'stakeholder_id');
    }

    public function participants()
    {
        return $this->hasMany(EventParticipant::class);
    }
}
