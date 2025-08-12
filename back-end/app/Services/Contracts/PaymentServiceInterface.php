<?php


namespace App\Services\Contracts;

interface PaymentServiceInterface
{
    /**
     * This transfers funds to a recipient based on a recipient code generated earlier
     *
     * @param string $countryCode
     * @param int $amount
     * @param string  $recipientCode
     * @return array
     */
    public function transferFundsToRecipient(string $countryCode, int $amount, string $recipientCode): array;
}
