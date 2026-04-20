<?php

namespace App\Http\ViewComposers;

use Illuminate\View\View;
use App\Models\Category;

class NavigationComposer
{
    public function compose(View $view)
    {
        $activeCategories = Category::where('is_active', true)
            ->withCount('products')
            ->orderBy('name')
            ->get();
            
        $view->with('navCategories', $activeCategories);
    }
}
