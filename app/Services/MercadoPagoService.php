<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class MercadoPagoService
{
    protected $base = 'https://api.mercadopago.com';
    protected $token;

    public function __construct()
    {
        $this->token = config('services.mercadopago.token') ?: env('MERCADO_PAGO_ACCESS_TOKEN');
    }

    protected function headers()
    {
        return [
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ];
    }

    public function createPixPayment(float $amount, string $description, string $payerEmail, $external_reference = null, $payerName = null)
    {
        $body = [
            'transaction_amount' => (float) $amount,
            'description' => $description,
            'payment_method_id' => 'pix',
            'payer' => [ 'email' => $payerEmail ?: 'no-reply@localhost' ],
        ];
        if ($external_reference) $body['external_reference'] = $external_reference;

        // add optional payer name fields when available
        if ($payerName) {
            $parts = preg_split('/\s+/', trim($payerName), 2);
            $body['payer']['first_name'] = $parts[0] ?? null;
            if (isset($parts[1])) $body['payer']['last_name'] = $parts[1];
        }

        // add notification_url if configured
        $notify = config('services.mercadopago.notification_url') ?: env('MERCADO_PAGO_NOTIFICATION_URL');
        if ($notify) $body['notification_url'] = $notify;

        $headers = $this->headers();
        // ensure JSON content-type and idempotency key
        $headers['Content-Type'] = 'application/json';
        $headers['X-Idempotency-Key'] = (string) Str::uuid();

        $res = Http::withHeaders($headers)->post($this->base . '/v1/payments', $body);
        return $res->successful() ? $res->json() : ['error' => true, 'status' => $res->status(), 'body' => $res->body()];
    }

    public function getPayment($id)
    {
        $res = Http::withHeaders($this->headers())->get($this->base . '/v1/payments/' . $id);
        return $res->successful() ? $res->json() : ['error' => true, 'status' => $res->status(), 'body' => $res->body()];
    }
}
