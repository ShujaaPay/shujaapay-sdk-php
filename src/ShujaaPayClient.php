<?php
namespace ShujaaPay;

class ShujaaPayClient {
    private $apiKey;
    private $baseUrl = "https://api.shujaapay.me/api/b2b";

    public function __construct($apiKey) {
        $this->apiKey = $apiKey;
    }

    private function post($path, $payload) {
        $ch = curl_init($this->baseUrl . $path);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer " . $this->apiKey,
                "Content-Type: application/json"
            ],
            CURLOPT_POSTFIELDS => json_encode($payload)
        ]);
        $res = curl_exec($ch);
        curl_close($ch);
        return json_decode($res, true);
    }

    public function createCheckoutSession($amount, $currency, $customerEmail, $redirectUrl) {
        return $this->post("/checkouts", [
            "amount" => $amount,
            "currency" => $currency,
            "customerEmail" => $customerEmail,
            "redirectUrl" => $redirectUrl
        ]);
    }

    public function createLedgerAccount($customerId, $customerName, $currency) {
        return $this->post("/ledger/accounts", [
            "customerId" => $customerId,
            "customerName" => $customerName,
            "currency" => $currency
        ]);
    }

    public function transferLedgerFunds($debitAccountId, $creditAccountId, $amount) {
        return $this->post("/ledger/transfers", [
            "debitAccountId" => $debitAccountId,
            "creditAccountId" => $creditAccountId,
            "amount" => $amount
        ]);
    }

    public function registerPaymentPointer($customerId, $customerName, $currency) {
        return $this->post("/ilp/pointers", [
            "customerId" => $customerId,
            "customerName" => $customerName,
            "currency" => $currency
        ]);
    }

    public function createCryptoWallet($customerId, $customerName, $blockchain) {
        return $this->post("/crypto/wallets", [
            "customerId" => $customerId,
            "customerName" => $customerName,
            "blockchain" => $blockchain
        ]);
    }

    public function executeStkPushToCrypto($phoneNumber, $amountKes, $destinationCryptoWalletId) {
        return $this->post("/hybrid/cash-in", [
            "phoneNumber" => $phoneNumber,
            "amountKes" => $amountKes,
            "destinationCryptoWalletId" => $destinationCryptoWalletId
        ]);
    }
}
