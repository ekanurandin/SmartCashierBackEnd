<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RecommendationController extends Controller
{
    public function index()
    {
        return response()->json([
            ['product' => 'Produk A', 'reason' => 'Berdasarkan pembelian sebelumnya', 'confidence' => 0.85],
            ['product' => 'Produk C', 'reason' => 'Populer di kalangan pelanggan serupa', 'confidence' => 0.72],
        ]);
    }

    public function refresh(Request $request)
    {
        return response()->json(['message' => 'Recommendations refreshed']);
    }
}