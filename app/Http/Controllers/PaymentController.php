<?php

namespace App\Http\Controllers;

use App\Mail\PaymentConfirmationMail;
use Illuminate\Http\Request;
use App\Models\Page;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;

class PaymentController extends Controller
{
    private $abacatePayApiKey;
    private $abacatePayBaseUrl;

    public function __construct()
    {
        $this->abacatePayApiKey = 'abc_dev_KeJLZnzyPEd1PS12PYEfkCUu';
        $this->abacatePayBaseUrl = 'https://api.abacatepay.com/v1';
    }

    public function show($uuid)
    {
        $page = Page::where('uuid', $uuid)->firstOrFail();

        if (empty($page->user_name) || empty($page->user_email)) {
            return redirect()->route('page.step6', $uuid);
        }

        return view('payment.show', compact('page'));
    }

    public function process(Request $request, $uuid)
    {
        $request->validate([
            'payment_method' => 'required|in:pix'
        ]);

        $page = Page::where('uuid', $uuid)->first();

        try {
            $billing = $this->createAbacatePayBilling($page);

            if ($billing && isset($billing["data"]) && isset($billing["data"]["id"])) {
                // Gerar QR Code PIX
                $qrCodeData = $this->generatePixQrCode($billing["data"]["id"], $billing["data"]["amount"]);

                if ($qrCodeData) {
                    $page->update([
                        'payment_id' => $billing['data']['id'],
                        'payment_status' => 'pending'
                    ]);

                    return view('payment.pix', [
                        'page' => $page,
                        'billing' => $billing['data'],
                        'qrCode' => $qrCodeData
                    ]);
                } else {
                    Log::error('Erro ao gerar QR Code PIX: ' . json_encode($billing));
                    throw new \Exception('Erro ao gerar QR Code PIX');
                }
            } else {
                Log::error('Erro ao criar cobrança no Abacate Pay: ' . json_encode($billing));
                throw new \Exception('Erro ao criar cobrança no Abacate Pay');
            }
        } catch (\Exception $e) {
            Log::error('Erro no pagamento Abacate Pay: ' . $e->getMessage());

            return back()->with('error', 'Erro ao processar pagamento. Tente novamente.');
        }
    }

    private function createAbacatePayBilling($page)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->abacatePayApiKey,
            'Content-Type' => 'application/json'
        ])->post($this->abacatePayBaseUrl . '/billing/create', [
            'frequency' => 'ONE_TIME',
            'methods' => ['PIX'],
            'products' => [
                [
                    'externalId' => $page->uuid,
                    'name' => $page->title,
                    'description' => $page->description ?: 'Página personalizada',
                    'quantity' => 1,
                    'price' => (int)($page->amount * 100)
                ]
            ],
            'returnUrl' => route('payment.show', $page->uuid),
            'completionUrl' => route('payment.success', $page->uuid),
            'customer' => [
                'name' => $page->user_name,
                'email' => $page->user_email,
                'cellphone' => $page->user_phone ?? '',
                'taxId' => preg_replace('/[^0-9]/', '', '46713208860')
            ],
            'allowCoupons' => false
        ]);

        Log::info(['PROCESS' => $response['data']]);

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('Erro na API Abacate Pay: ' . $response->body());
        return null;
    }

    private function generatePixQrCode($billingId, $amount)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->abacatePayApiKey,
            'Content-Type' => 'application/json'
        ])->post($this->abacatePayBaseUrl . '/pixQrCode/create', [
            'id' => $billingId,
            'amount' => (int) $amount
        ]);

        Log::info($response);

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('Erro ao gerar QR Code PIX: ' . $response->body());
        return null;
    }

    // Rota para Server-Sent Events - Frontend escuta esta rota
    public function paymentEvents($uuid)
    {
        $page = Page::where('uuid', $uuid)->firstOrFail();

        return response()->stream(function () use ($page) {
            ob_start();
            echo "data: " . json_encode(['status' => 'connected', 'message' => 'Aguardando pagamento...']) . "\n\n";
            ob_flush();
            flush();

            // Manter conexão aberta por até 10 minutos
            $startTime = time();
            while (time() - $startTime < 600) {
                // Verificar se o pagamento foi confirmado
                $page->refresh();

                if ($page->payment_status === 'completed') {
                    echo "data: " . json_encode([
                        'status' => 'paid',
                        'message' => 'Pagamento confirmado!',
                        'redirect' => route('payment.success', $page->uuid)
                    ]) . "\n\n";
                    ob_flush();
                    flush();
                    break;
                }

                sleep(1);
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
        ]);
    }

    public function success($uuid)
    {
        $page = Page::where('uuid', $uuid)->firstOrFail();
        return view('payment.success', compact('page'));
    }

    // Webhook - chamado automaticamente pelo sistema externo
    public function webhook(Request $request)
    {
        $webhookSecret = $request->query('webhookSecret');
        $expectedSecret = env('ABACATE_WEBHOOK_SECRET', '123');

        if ($webhookSecret !== $expectedSecret) {
            Log::warning('Webhook Abacate Pay com secret inválido');
            return response()->json(['error' => 'Invalid webhook secret'], 401);
        }

        $data = $request->input('data');
        $billingStatus = $data['billing']['status'] ?? null; // Pega o status do billing

        if ($billingStatus === 'PAID') {
            return $this->handleBillingPaid($data);
        }

        return response()->json([
            'status' => 'ok',
            'message' => 'Evento não processado (não é PAID)'
        ]);
    }

    private function handleBillingPaid($data)
    {
        if (isset($data['billing']['id'])) {
            $billingId = $data['billing']['id'];

            $page = Page::where('payment_id', $billingId)->first();

            if (!$page) {
                Log::warning('Página não encontrada para billing ID: ' . $billingId);
                return response()->json(['error' => 'Page not found'], 404);
            }

            $page->update([
                'status' => 'paid',
                'payment_status' => 'completed',
                'paid_at' => now()
            ]);

            // Enviar e-mail de confirmação
            try {
                Mail::to($page->user_email)->send(new PaymentConfirmationMail($page));
            } catch (\Exception $e) {
                Log::error('Erro ao enviar email de confirmação: ' . $e->getMessage());
            }

            // Retornar resposta de sucesso para a plataforma de pagamento
            return response()->json([
                'status' => 'success',
                'message' => 'Pagamento processado com sucesso',
                'page_uuid' => $page->uuid,
                'processed_at' => now()->toISOString()
            ]);
        } else {
            Log::error('ID de cobrança não encontrado no webhook', [
                'data' => $data
            ]);

            return response()->json([
                'error' => 'Billing ID not found',
                'received_data' => $data
            ], 400);
        }
    }
}
