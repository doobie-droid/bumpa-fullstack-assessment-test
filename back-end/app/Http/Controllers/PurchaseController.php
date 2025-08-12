<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePurchaseRequest;
use App\Http\Requests\UpdatePurchaseRequest;
use App\Models\Purchase;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $purchases = Purchase::paginate(15);

        return response()->json($purchases);
    }
    public function simulatePurchase(Request $request)
    {
        $user = $request->user();

        $user->purchases()->create([
            'amount' => rand(1000, 10000),
            'items_count' => rand(1, 5),
            'purchased_at' => now()
        ]);

        return response()->json(['message' => 'Purchase simulated successfully']);
    }
}
