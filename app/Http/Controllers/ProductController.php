<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    public function list(): View
    {
        $products = Product::orderBy('code')->get();
        return view(
            'products.list',
            [
                'products' => $products
            ]
        );
    }

    public function view(string $productCode): View
    {
        $product = Product::where('code', $productCode)->firstOrFail();
        return view('products.view', [
            'product' => $product,
        ]);
    }
}
