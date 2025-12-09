<?php
/**
 * Service FaucetPay API - Retraits automatiques
 */

namespace Services;

class FaucetPayAPI
{
    private string $apiKey;
    private string $apiUrl;

    public function __construct()
    {
        $this->apiKey = FAUCETPAY_API_KEY;
        $this->apiUrl = FAUCETPAY_API_URL;
    }

    /**
     * Vérifie si une adresse est valide sur FaucetPay
     */
    public function checkAddress(string $address, string $currency): array
    {
        return $this->request('checkaddress', [
            'address' => $address,
            'currency' => strtolower($currency)
        ]);
    }

    /**
     * Envoie un paiement
     */
    public function sendPayment(string $address, float $amount, string $currency, ?string $referral = null): array
    {
        $params = [
            'to' => $address,
            'amount' => $amount,
            'currency' => strtolower($currency)
        ];

        if ($referral) {
            $params['referral'] = $referral;
        }

        return $this->request('send', $params);
    }

    /**
     * Récupère le solde du compte FaucetPay
     */
    public function getBalance(string $currency): array
    {
        return $this->request('balance', [
            'currency' => strtolower($currency)
        ]);
    }

    /**
     * Récupère les devises supportées
     */
    public function getCurrencies(): array
    {
        return $this->request('currencies');
    }

    /**
     * Récupère l'historique des paiements
     */
    public function getPayouts(int $count = 100): array
    {
        return $this->request('payouts', [
            'count' => $count
        ]);
    }

    /**
     * Effectue une requête vers l'API FaucetPay
     */
    private function request(string $endpoint, array $params = []): array
    {
        $params['api_key'] = $this->apiKey;

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $this->apiUrl . $endpoint,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($params),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/x-www-form-urlencoded'
            ]
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return [
                'status' => 0,
                'message' => 'Erreur de connexion: ' . $error
            ];
        }

        $data = json_decode($response, true);

        if (!$data) {
            return [
                'status' => 0,
                'message' => 'Réponse invalide de FaucetPay'
            ];
        }

        return $data;
    }

    /**
     * Convertit le montant en unité FaucetPay (satoshis pour BTC)
     */
    public function toSmallestUnit(float $amount, string $currency): int
    {
        $multipliers = [
            'btc' => 100000000,  // satoshis
            'eth' => 100000000,  // gwei (FaucetPay utilise 8 décimales)
            'ltc' => 100000000,
            'doge' => 100000000,
            'bch' => 100000000,
            'dash' => 100000000,
            'dgb' => 100000000,
            'trx' => 100000000,
            'usdt' => 100000000,
            'fey' => 100000000,
            'zec' => 100000000,
            'bnb' => 100000000,
            'sol' => 100000000,
        ];

        $currency = strtolower($currency);
        $multiplier = $multipliers[$currency] ?? 100000000;

        return (int)round($amount * $multiplier);
    }

    /**
     * Convertit de l'unité FaucetPay vers l'unité standard
     */
    public function fromSmallestUnit(int $amount, string $currency): float
    {
        return $amount / 100000000;
    }
}
