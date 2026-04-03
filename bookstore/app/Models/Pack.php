<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pack extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'price', 'original_price',
        'image', 'is_active', 'is_featured', 'theme_color'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'original_price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function books()
    {
        return $this->belongsToMany(Book::class, 'book_pack');
    }

    public function getBooksCountAttribute()
    {
        return $this->books()->count();
    }

    public function getTotalValueAttribute()
    {
        return $this->books()->sum('current_price');
    }

    public function getDiscountPercentAttribute()
    {
        if ($this->original_price && $this->original_price > 0) {
            return round((($this->original_price - $this->price) / $this->original_price) * 100);
        }
        
        $totalValue = $this->total_value;
        if ($totalValue > 0) {
            return round((($totalValue - $this->price) / $totalValue) * 100);
        }
        
        return 0;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
