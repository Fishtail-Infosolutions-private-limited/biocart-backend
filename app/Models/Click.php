<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Click extends Model
{
    protected $fillable = [
        'affiliate_link_id',
        'product_id',
        'influencer_id',
        'ip_address',
        'user_agent',
        'referer',
    ];

    public function affiliateLink()
    {
        return $this->belongsTo(AffiliateLink::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function influencer()
    {
        return $this->belongsTo(User::class, 'influencer_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'influencer_id');
    }
}
