<?php

namespace App\Listeners;

use App\Events\BadgeUnlocked;
use App\Services\Contracts\PaymentServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class ProcessCashback
{
    /**
     * Create the event listener.
     */
    public function __construct(public PaymentServiceInterface $paymentService) {}

    /**
     * Handle the event.
     */
    public function handle(BadgeUnlocked $event): void
    {
        $this->paymentService->transferFundsToRecipient("NG", 300*100,$event->user->beneficiary_code);

        Log::info("Cashback processed for user {$event->user->id} - Badge: {$event->badge->name}");
    }
}
