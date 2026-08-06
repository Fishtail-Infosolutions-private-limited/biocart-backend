<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AffiliateLink extends Model
{
    protected $fillable = [
        'product_id',
        'store_name',
        'store_logo',
        'affiliate_url',
        'is_primary',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'clicks_count' => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function clicks()
    {
        return $this->hasMany(Click::class);
    }


    public function incrementClicks()
    {
        $this->increment('clicks_count');
    }
}
