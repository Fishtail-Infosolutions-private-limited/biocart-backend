<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InfluencerProfile extends Model {
    protected $fillable = [
        'user_id',
        'bio',
        'category',
        'contact_email',
        'social_links',
        'cover_image',
    ];

    protected $casts = [
        'social_links' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
