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
     * List paginated purchases.
     *
     * Returns a paginated list of purchases, 15 per page.
     *
     * @group Purchases
     * @authenticated
     *
     * @response 200 {
     *   "current_page": 1,
     *   "data": [
     *     {
     *       "id": "uuid",
     *       "user_id": "uuid",
     *       "amount": "1500.00",
     *       "items_count": 3,
     *       "purchased_at": "2024-01-01T12:00:00.000000Z",
     *       "created_at": "2024-01-01T12:00:00.000000Z",
     *       "updated_at": "2024-01-01T12:00:00.000000Z"
     *     }
     *   ],
     *   "first_page_url": "http://yourapp.test/api/purchases?page=1",
     *   "from": 1,
     *   "last_page": 5,
     *   "last_page_url": "http://yourapp.test/api/purchases?page=5",
     *   "links": [...],
     *   "next_page_url": "http://yourapp.test/api/purchases?page=2",
     *   "path": "http://yourapp.test/api/purchases",
     *   "per_page": 15,
     *   "prev_page_url": null,
     *   "to": 15,
     *   "total": 75
     * }
     *
     * @response 401 {
     *   "message": "Unauthenticated."
     * }
     */    public function index()
    {
        $purchases = Purchase::paginate(15);

        return response()->json($purchases);
    }
    /**
     * Simulate a purchase for the authenticated user.
     *
     * Creates a random purchase for the user with:
     * - `items_count` randomly between 1 and 5
     * - `amount` randomly between 1000 and 10000
     * 
     * Then increments the user's total spent and checks/unlocks achievements.
     *
     * @group Purchases
     *
     * @response 200 {
     *   "message": "Purchase simulated successfully"
     * }
     *
     * @response 401 {
     *   "message": "Unauthenticated."
     * }
     */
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
