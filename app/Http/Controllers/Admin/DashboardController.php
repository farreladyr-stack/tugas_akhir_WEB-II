<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard statistics and overview.
     */
    public function index(): View
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalStock = Product::sum('stock');
        $totalMessages = ContactMessage::count();

        $recentProducts = Product::with('category')->latest()->take(5)->get();
        $categories = Category::withCount('products')->orderByDesc('products_count')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalStock',
            'totalMessages',
            'recentProducts',
            'categories'
        ));
    }
}
