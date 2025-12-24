<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $businessId = Auth::user()->business_id;

        // Total products
        $totalProducts = Product::where('business_id', $businessId)->count();

        // Low stock products (quantity <= 5)
        $lowStockProducts = Product::where('business_id', $businessId)
                                   ->where('quantity', '<=', 5)
                                   ->get();

        // Pass variables to the view
        return view('dashboard', [
            'totalProducts' => $totalProducts,
            'lowStockProducts' => $lowStockProducts,
        ]);
    }
}
