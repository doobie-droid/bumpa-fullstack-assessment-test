<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePurchaseRequest;
use App\Http\Requests\UpdatePurchaseRequest;
use App\Models\Purchase;
use App\Services\AchievementService;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function __construct(protected AchievementService $achievementService) {}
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

        $purchase = Purchase::create([
            'user_id' => $user->id,
            'amount' => rand(1000, 10000),
            'items_count' => rand(1, 5),
            'purchased_at' => now()
        ]);

        $user->increment('total_spent', $purchase->amount);

        $userWithPurchases = $purchase->user()->with('purchases')->first();

        $this->achievementService->checkAndUnlockAchievements($userWithPurchases);

        return response()->json(['message' => 'Purchase simulated successfully']);
    }
}
