<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $totalProducts = Product::count();
        $totalStock = Product::sum('quantity');
        
        // SQLite supports standard multiplication sum
        $stockValue = Product::selectRaw('SUM(price * quantity) as value')->value('value') ?? 0;
        
        $totalCategories = Category::count();
        $lowStockCount = Product::where('quantity', '<', 10)->count();
        
        $recentMovements = StockMovement::with('product')
            ->latest()
            ->take(5)
            ->get();
            
        $lowStockProducts = Product::with('category')
            ->where('quantity', '<', 10)
            ->orderBy('quantity', 'asc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalStock',
            'stockValue',
            'totalCategories',
            'lowStockCount',
            'recentMovements',
            'lowStockProducts'
        ));
    }
}
