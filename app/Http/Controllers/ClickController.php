<?php

namespace App\Http\Controllers;

use App\Models\AffiliateLink;
use App\Models\Click;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Jenssegers\Agent\Agent;

class ClickController extends Controller
{
    use ApiResponse;

    public function track(Request $request, AffiliateLink $affiliateLink)
    {
        // Parse user agent
        $agent = new Agent();
        $agent->setUserAgent($request->userAgent());

        // Get location from IP (free API)
        $location = $this->getLocationFromIp($request->ip());

        // Create the click record
        $click = Click::create([
            'affiliate_link_id' => $affiliateLink->id,
            'product_id' => $affiliateLink->product_id,
            'influencer_id' => $affiliateLink->product->influencer_id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'referer' => $request->headers->get('referer'),
            'country' => $location['country'] ?? null,
            'city' => $location['city'] ?? null,
            'device' => $agent->device() ?: null,
            'browser' => $agent->browser() ?: null,
            'os' => $agent->platform() ?: null,
            'platform' => $this->getPlatformType($agent),
        ]);

        $affiliateLink->increment('clicks_count');

        return redirect()->away($affiliateLink->affiliate_url);
    }

    private function getLocationFromIp($ip)
    {
        // Use ipapi.co (free, no API key required for simple usage)
        try {
            $response = Http::get("https://ipapi.co/{$ip}/json/");
            if ($response->successful()) {
                $data = $response->json();
                return [
                    'country' => $data['country_name'] ?? null,
                    'city' => $data['city'] ?? null,
                ];
            }
        } catch (\Exception $e) {
            // Fallback to null
        }

        return ['country' => null, 'city' => null];
    }

    private function getPlatformType($agent)
    {
        if ($agent->isMobile()) {
            return 'Mobile';
        } elseif ($agent->isTablet()) {
            return 'Tablet';
        } else {
            return 'Desktop';
        }
    }
}
