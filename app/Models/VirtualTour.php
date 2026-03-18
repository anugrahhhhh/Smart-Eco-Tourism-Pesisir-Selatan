<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\Destination;
// Jika Anda belum punya model TourSpot, baris di bawah bisa dihapus/komentar
use App\Models\TourSpot; 

class VirtualTour extends Model
{
    use HasFactory;

    protected $fillable = [
        'destination_id',
        'name',
        'slug',
        'description',
        'thumbnail',
        'duration',
        'difficulty',
        'status',
        'completion_count',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($tour) {
            if (empty($tour->slug)) {
                $tour->slug = Str::slug($tour->name);
            }
        });
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function tourSpots()
    {
        // Pastikan class TourSpot ada. Jika tidak, ini bisa bikin error.
        return $this->hasMany(TourSpot::class)->orderBy('order');
    }

    public function completedBy()
    {
        return $this->belongsToMany(User::class, 'user_virtual_tour');
    }

    public function incrementCompletionCount()
    {
        $this->increment('completion_count');
    }
}