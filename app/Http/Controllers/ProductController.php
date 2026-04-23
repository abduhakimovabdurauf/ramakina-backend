<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function index(): JsonResponse
    {
        $products = Product::orderByDesc('created_at')->get()->map(function ($product) {
            return [
                'id'          => $product->id,
                'name'        => $product->name,
                'description' => $product->description,
                'created_at'  => $product->created_at->format('Y-m-d H:i:s'),
                'images'      => collect($product->images ?? [])->map(
                    fn ($img) => '/storage/' . ltrim($img, '/')
                )->values()->all(),
            ];
        });

        return response()->json(['status' => 'success', 'data' => $products]);
    }
}
