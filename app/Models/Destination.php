<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Destination extends Model
{
    use HasFactory;

    protected $fillable = [
        'stakeholder_id',
        'name',
        'slug',
        'description',
        'full_description',
        'location',
        'latitude',
        'longitude',
        'thumbnail',
        'gallery',
        'status',
        'view_count',
    ];

    protected $casts = [
        'gallery' => 'array',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($destination) {
            if (empty($destination->slug)) {
                $destination->slug = Str::slug($destination->name);
            }
        });
    }

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }

    public function virtualTours()
    {
        return $this->hasMany(VirtualTour::class);
    }

    public function tourismEvents()
    {
        return $this->hasMany(TourismEvent::class);
    }

    public function conservationActivities()
    {
        return $this->hasMany(ConservationActivity::class);
    }

    public function reports()
    {
        return $this->hasMany(EnvironmentalReport::class);
    }

    public function incrementViewCount()
    {
        $this->increment('view_count');
    }
}