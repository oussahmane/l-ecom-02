<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Category;

class StoreController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with('primaryImage')
            ->where('is_featured', true)
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::where('is_active', true)
            ->withCount('products')
            ->get();

        return view('home', compact('featuredProducts', 'categories'));
    }

    public function shop(Request $request)
    {
        $query = Product::with(['category', 'primaryImage'])
            ->where('is_active', true);

        // Define filters for reuse in faceted counts
        $applyFilters = function($q) use ($request) {
            if ($request->filled('search')) {
                $search = $request->search;
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('category', function ($cq) use ($search) {
                            $cq->where('name', 'like', "%{$search}%");
                        });
                });
            }

            if ($request->filled('gender')) {
                $q->where('gender', $request->gender);
            }

            if ($request->filled('age_group')) {
                $q->where('age_group', $request->age_group);
            }

            if ($request->filled('min_price')) {
                $q->where('price', '>=', $request->min_price);
            }
            if ($request->filled('max_price')) {
                $q->where('price', '<=', $request->max_price);
            }
        };

        // Apply filters to main product query
        $applyFilters($query);

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Sorting
        switch ($request->get('sort', 'newest')) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12)->withQueryString();

        // Faceted Category Counts
        $categories = Category::withCount(['products' => function ($q) use ($applyFilters) {
            $applyFilters($q->where('is_active', true));
        }])->get();

        // Faceted Demographic Counts
        $demographics = [];
        $ageGroups = ['adult', 'kid', 'baby'];
        $genders = ['male', 'female', 'unisex'];

        foreach ($ageGroups as $age) {
            foreach ($genders as $gender) {
                $countQuery = Product::where('is_active', true)
                    ->where('age_group', $age)
                    ->where('gender', $gender);
                
                // Apply ONLY the other filters (Search and Price)
                if ($request->filled('search')) {
                    $search = $request->search;
                    $countQuery->where(function ($sub) use ($search) {
                        $sub->where('name', 'like', "%{$search}%")
                            ->orWhere('description', 'like', "%{$search}%");
                    });
                }
                if ($request->filled('min_price')) {
                    $countQuery->where('price', '>=', $request->min_price);
                }
                if ($request->filled('max_price')) {
                    $countQuery->where('price', '<=', $request->max_price);
                }

                $demographics["{$age}_{$gender}"] = $countQuery->count();
            }
        }

        return view('shop.index', compact('products', 'categories', 'demographics'));
    }

    public function show($slug)
    {
        $product = Product::with(['category', 'images', 'sizes'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedProducts = Product::with(['category', 'primaryImage'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->latest()
            ->take(4)
            ->get();

        return view('shop.show', compact('product', 'relatedProducts'));
    }
}
