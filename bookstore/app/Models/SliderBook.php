<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SliderBook extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id', 'custom_image', 'custom_title', 'custom_description', 'order', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    public function getDisplayImageAttribute()
    {
        return $this->custom_image ?? $this->book?->image;
    }

    public function getDisplayTitleAttribute()
    {
        return $this->custom_title ?? $this->book?->title;
    }

    public function getDisplayDescriptionAttribute()
    {
        return $this->custom_description ?? $this->book?->description;
    }

    public function getDisplayPriceAttribute()
    {
        return $this->book?->current_price;
    }

    public function getDisplayAuthorAttribute()
    {
        return $this->book?->author?->name;
    }

    public function getDisplaySlugAttribute()
    {
        return $this->book?->slug;
    }

    public function getIsBookAttribute()
    {
        return $this->book_id !== null;
    }
}
