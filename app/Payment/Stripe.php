<?php
namespace App\Payment;

use App\App;

/**
 * Client minimal de l'API Stripe Checkout (sans dépendance Composer).
 * Utilisé uniquement avec une clé de test (sk_test_...).
 * Sans clé configurée, la boutique bascule sur un paiement simulé.
 */
class Stripe{

    const API = 'https://api.stripe.com/v1/';

    public static function enabled(){
        return self::key() !== '';
    }

    private static function key(){
        return trim(App::env('STRIPE_SECRET_KEY'));
    }

    /**
     * Crée une session Stripe Checkout pour une commande.
     * @param object $order commande (id, email)
     * @param array $lines lignes de la commande (designation, quantite, prix_unitaire)
     * @return object session Stripe (id, url)
     */
    public static function createCheckoutSession($order, array $lines, $successUrl, $cancelUrl){
        $params = [
            'mode' => 'payment',
            'success_url' => $successUrl,
            'cancel_url' => $cancelUrl,
            'client_reference_id' => (string) $order->id,
            'customer_email' => $order->email,
            'locale' => 'fr',
            'metadata' => ['order_id' => (string) $order->id],
            'line_items' => [],
        ];
        foreach($lines as $line){
            $params['line_items'][] = [
                'quantity' => (int) $line->quantite,
                'price_data' => [
                    'currency' => 'eur',
                    'unit_amount' => (int) round($line->prix_unitaire * 100),
                    'product_data' => ['name' => $line->designation],
                ],
            ];
        }
        return self::request('POST', 'checkout/sessions', $params);
    }

    public static function retrieveSession($id){
        return self::request('GET', 'checkout/sessions/'.rawurlencode($id));
    }

    private static function request($method, $path, array $params = []){
        $ch = curl_init(self::API.$path);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD => self::key().':',
            CURLOPT_TIMEOUT => 20,
            CURLOPT_HTTPHEADER => ['Stripe-Version: 2024-06-20'],
        ]);
        if($method === 'POST'){
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
        }
        $body = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if($body === false){
            throw new \RuntimeException('Stripe injoignable : '.$error);
        }
        $data = json_decode($body);
        if($status >= 400 || !$data){
            $message = $data->error->message ?? 'réponse inattendue';
            throw new \RuntimeException('Erreur Stripe : '.$message);
        }
        return $data;
    }
}
