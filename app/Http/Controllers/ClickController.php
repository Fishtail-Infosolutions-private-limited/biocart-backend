<?php

namespace App\Http\Controllers;

use App\Models\AffiliateLink;
use App\Models\Click;
use Illuminate\Http\Request;

class ClickController extends Controller
{
    public function track(Request $request, AffiliateLink $affiliateLink)
    {
        Click::create([
            'affiliate_link_id' => $affiliateLink->id,
            'product_id' => $affiliateLink->product_id,
            'influencer_id' => $affiliateLink->product->influencer_id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'referer' => $request->headers->get('referer'),
        ]);

        $affiliateLink->incrementClicks();

        return redirect()->away($affiliateLink->affiliate_url);
    }
}
