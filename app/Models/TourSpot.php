<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourSpot extends Model
{
    use HasFactory;

    protected $fillable = [
        'virtual_tour_id',
        'name',
        'order',
        'description',
        'panorama_image',
        'position_x',
        'position_y',
        'position_z',
        'hotspots',
        'audio_guide',
    ];

    protected $casts = [
        'hotspots' => 'array',
        'position_x' => 'decimal:2',
        'position_y' => 'decimal:2',
        'position_z' => 'decimal:2',
    ];

    public function virtualTour()
    {
        return $this->belongsTo(VirtualTour::class);
    }
}