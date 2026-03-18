<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\Destination;

class EducationalContent extends Model
{
    use HasFactory;

    protected $fillable = [
        'destination_id', // Penting: untuk relasi ke destinasi
        'title',
        'slug',
        'type',           // Menggantikan 'category' agar sesuai controller admin (article/video)
        'content',
        'video_url',
        'journal_url',
        'thumbnail',
        'status',         // published/draft
        'view_count',
        'submitted_by_id',
        'validated_by_id',
        'validation_status',
        'validation_notes',
        'validated_at',
    ];

    protected $casts = [
        'media' => 'array',
        'validated_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($content) {
            if (empty($content->slug)) {
                $content->slug = Str::slug($content->title);
            }
            // Set default view count 0 jika kosong
            if (is_null($content->view_count)) {
                $content->view_count = 0;
            }
        });
    }

    /**
     * Relasi ke Model Destination
     * Penting agar tidak error di halaman Admin Index
     */
    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    /**
     * Fungsi untuk menambah jumlah views
     */
    public function incrementViewCount()
    {
        $this->increment('view_count');
    }

    public function submittedBy()
    {
        return $this->belongsTo(User::class, 'submitted_by_id');
    }

    public function validatedBy()
    {
        return $this->belongsTo(User::class, 'validated_by_id');
    }
}