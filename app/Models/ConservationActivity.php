<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConservationActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'destination_id',
        'stakeholder_id',
        'title',
        'description',
        'category',
        'status',
        'start_date',
        'end_date',
        'volunteers_count',
        'max_volunteers',
        'results',
        'image',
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

    public function volunteers()
    {
        return $this->hasMany(Volunteer::class, 'conservation_activity_id');
    }
}
