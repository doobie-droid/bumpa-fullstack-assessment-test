<?php

namespace App\Services;

use App\Models\User;
use App\Services\Contracts\PaymentServiceInterface;
use Illuminate\Support\Facades\Log;

class PaystackService implements PaymentServiceInterface

{
    public function transferFundsToRecipient(string $countryCode, int $amount, string $recipientCode): array
    {
        Log::info("Transferring funds to Recipient", [
            "countryCode" => $countryCode,
            "amount" => $amount,
            "recipientCode" => $recipientCode
        ]);

        return [];
    }
}
