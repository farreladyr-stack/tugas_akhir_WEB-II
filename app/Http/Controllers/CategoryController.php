<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Display all product categories.
     */
    public function index(): View
    {
        $categories = Category::withCount('products')->orderBy('name')->get();

        return view('pages.categories.index', compact('categories'));
    }

    /**
     * Display products inside a specific category.
     */
    public function show(Category $category): View
    {
        $products = $category->products()->with('category')->latest()->paginate(9);
        $categories = Category::withCount('products')->orderBy('name')->get();

        return view('pages.categories.show', compact('category', 'products', 'categories'));
    }
}
