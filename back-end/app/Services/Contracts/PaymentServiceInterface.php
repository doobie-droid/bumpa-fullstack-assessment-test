<?php


namespace App\Services\Contracts;

interface PaymentServiceInterface
{
    /**
     * This transfers funds to a recipient based on a recipient code generated earlier, it uses the smaller denomination i.e. cent or kobo or shillings
     *
     * @param string $countryCode
     * @param int $amountInSecondaryUnit 
     * @param string  $recipientCode
     * @return array
     */
    public function transferFundsToRecipient(string $countryCode, int $amountInSecondaryUnit, string $recipientCode): array;
}
