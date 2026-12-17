<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Collection extends Model
{
    protected $fillable = [
        'influencer_id',
        'name',
        'slug',
        'description',
        'avatar',
        'cover_image',
        'display_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function influencer()
    {
        return $this->belongsTo(User::class, 'influencer_id');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class)
            ->withPivot('display_order')
            ->orderByPivot('display_order', 'asc');
    }

    // Auto-generate slug
    public static function boot()
    {
        parent::boot();
        static::creating(function ($collection) {
            if (empty($collection->slug)) {
                $collection->slug = Str::slug($collection->name) . '-' . uniqid();
            }
        });
    }
}
