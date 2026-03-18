<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnvironmentalReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'destination_id',
        'stakeholder_id',
        'report_type',
        'description',
        'impact',
        'severity',
        'status',
        'image',
        'reported_at',
        'resolved_at',
        'action_taken',
    ];

    protected $casts = [
        'reported_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function stakeholder()
    {
        return $this->belongsTo(User::class, 'stakeholder_id');
    }
}
