<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'influencer_id',
        'category_id',
        'title',
        'slug',
        'short_description',
        'full_description',
        'review',
        'images',
        'price',
        'discount_price',
        'coupon_code',
        'display_order',
        'is_featured',
        'is_trending',
        'is_active',
    ];

    protected $casts = [
        'images' => 'array',
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_trending' => 'boolean',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function influencer()
    {
        return $this->belongsTo(User::class, 'influencer_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Auto-generate slug from title
    public static function boot()
    {
        parent::boot();
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->title) . '-' . uniqid();
            }
        });
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeTrending($query)
    {
        return $query->where('is_trending', true);
    }

    public function scopeByInfluencer($query, $influencerId)
    {
        return $query->where('influencer_id', $influencerId);
    }
    public function affiliateLinks()
    {
        return $this->hasMany(AffiliateLink::class);
    }

    public function clicks()
    {
        return $this->hasMany(Click::class);
    }
}
