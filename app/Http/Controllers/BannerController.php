<?php
// app/Http/Controllers/BannerController.php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    use ApiResponse;

    /**
     * Get active banners (public).
     */
    public function index(Request $request)
    {
        $banners = Banner::active()
            ->orderBy('display_order')
            ->get();

        return $this->successResponse($banners, 'Banners retrieved successfully.');
    }

    /**
     * Create a new banner (Admin only).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image_url' => 'required|string|max:255',
            'link_url' => 'nullable|string|url',
            'position' => 'nullable|string|max:50',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after:starts_at',
        ]);

        $banner = Banner::create($validated);

        return $this->successResponse($banner, 'Banner created successfully.', 201);
    }

    /**
     * Update a banner (Admin only).
     */
    public function update(Request $request, Banner $banner)
    {
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'image_url' => 'sometimes|string|max:255',
            'link_url' => 'nullable|string|url',
            'position' => 'nullable|string|max:50',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after:starts_at',
        ]);

        $banner->update($validated);

        return $this->successResponse($banner, 'Banner updated successfully.');
    }

    /**
     * Delete a banner (Admin only).
     */
    public function destroy(Banner $banner)
    {
        $banner->delete();

        return $this->successResponse(null, 'Banner deleted successfully.');
    }
}
