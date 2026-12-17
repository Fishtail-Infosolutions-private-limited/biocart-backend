<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    use ApiResponse;

    // ----------------- Public -----------------

    /**
     * List all active categories.
     */
    public function index()
    {
        $categories = Cache::remember('categories_active_list', 600, function () {
            return Category::where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'slug', 'icon'])
                ->toArray();
        });

        return $this->successResponse(
            $categories,
            'Categories retrieved successfully.'
        );
    }

    /**
     * Show a single category.
     */
    public function show(Category $category)
    {
        return $this->successResponse(
            $category,
            'Category retrieved successfully.'
        );
    }

    // ----------------- Admin Only -----------------

    /**
     * Create a new category (Admin only).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $category = Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        Cache::forget('categories_active_list');

        return $this->successResponse(
            $category,
            'Category created successfully.',
            201
        );
    }

    /**
     * Update a category (Admin only).
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        // If name is updated, regenerate slug
        if (isset($validated['name'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $category->update($validated);
        Cache::forget('categories_active_list');

        return $this->successResponse(
            $category,
            'Category updated successfully.'
        );
    }

    /**
     * Delete a category (Admin only).
     */
    public function destroy(Category $category)
    {
        // Check if any products are using this category
        if ($category->products()->exists()) {
            return $this->errorResponse(
                'Cannot delete category because it has associated products.',
                null,
                422
            );
        }

        $category->delete();
        Cache::forget('categories_active_list');

        return $this->successResponse(
            null,
            'Category deleted successfully.'
        );
    }
}
