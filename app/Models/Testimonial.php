<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'full_name',
        'city',
        'state',
        'media_type',
        'media_path',
    ];


    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
