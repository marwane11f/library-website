<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PickYourPackConfig extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'book_count', 'price', 'description', 'is_active', 'image', 'banner_image'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'book_count' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
