<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Database\QueryException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class KkiapayDepositController extends Controller
{
    public function start(Request $request): JsonResponse
    {
        abort_unless($request->user()->account_status === 'active', 403, 'Ton compte doit être actif pour déposer.');
        abort_unless($this->isConfigured(), 503, 'KKiaPay Sandbox n’est pas configuré. Ajoute les clés de test dans le fichier .env.');

        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:1', 'max:100000000'],
        ]);

        $wallet = $request->user()->wallet;
        abort_if($wallet === null, 404, 'Portefeuille introuvable.');

        $transaction = Transaction::query()->create([
            'reference' => 'BMD-'.Str::upper(Str::random(20)),
            'type' => 'deposit',
            'status' => 'pending',
            'recipient_id' => $request->user()->id,
            'amount_minor' => (int) $data['amount'],
            'currency' => $wallet->currency,
            'channel' => 'kkiapay_sandbox',
            'description' => 'Dépôt KKiaPay en attente de confirmation',
            'metadata' => ['environment' => 'sandbox'],
        ]);

        return response()->json([
            'transaction' => $transaction->id,
            'reference' => $transaction->reference,
            'amount' => $transaction->amount_minor,
            'key' => config('services.kkiapay.public_key'),
            'sandbox' => true,
            'confirm_url' => route('client.deposit.confirm', $transaction),
            'name' => $request->user()->name,
            'email' => $request->user()->email,
            'phone' => $request->user()->phone,
        ]);
    }

    public function confirm(Request $request, Transaction $transaction): JsonResponse
    {
        abort_unless(
            $transaction->recipient_id === $request->user()->id && $transaction->type === 'deposit',
            404
        );
        abort_unless($this->isConfigured(), 503, 'KKiaPay Sandbox n’est pas configuré.');

        $data = $request->validate([
            'provider_transaction_id' => ['required', 'string', 'max:100'],
        ]);

        if ($transaction->status === 'completed') {
            return response()->json(['ok' => true, 'message' => 'Ce dépôt a déjà été crédité.']);
        }

        if ($transaction->status !== 'pending') {
            return response()->json(['ok' => false, 'message' => 'Ce dépôt n’est plus en attente.'], 422);
        }

        try {
            $response = Http::timeout(15)
                ->acceptJson()
                ->withHeaders([
                    'X-API-KEY' => config('services.kkiapay.public_key'),
                    'X-PRIVATE-KEY' => config('services.kkiapay.private_key'),
                    'X-SECRET-KEY' => config('services.kkiapay.secret'),
                ])
                ->post(config('services.kkiapay.base_url').'/api/v1/transactions/status', [
                    'transactionId' => $data['provider_transaction_id'],
                ]);
        } catch (ConnectionException) {
            return response()->json([
                'ok' => false,
                'message' => 'KKiaPay ne répond pas pour le moment. Le dépôt reste en attente ; tu peux réessayer.',
            ], 503);
        }

        if (! $response->successful()) {
            return response()->json([
                'ok' => false,
                'message' => 'KKiaPay n’a pas pu confirmer ce paiement. Le solde n’a pas été modifié.',
            ], 422);
        }

        $payload = $response->json();
        $verified = $payload['data'] ?? $payload['transaction'] ?? $payload;
        $status = strtoupper((string) ($verified['status'] ?? $payload['status'] ?? ''));
        $paid = $status === 'SUCCESS'
            || ($verified['isPaymentSucces'] ?? $payload['isPaymentSucces'] ?? false) === true;
        $verifiedAmount = $verified['amount'] ?? $payload['amount'] ?? null;
        $partnerId = $verified['partnerId'] ?? $verified['partner_id'] ?? $payload['partnerId'] ?? $payload['partner_id'] ?? null;

        if (! $paid || ! is_numeric($verifiedAmount) || (int) $verifiedAmount !== $transaction->amount_minor) {
            return response()->json([
                'ok' => false,
                'message' => 'Le paiement n’est pas confirmé ou le montant ne correspond pas. Aucun solde n’a été crédité.',
            ], 422);
        }

        if (! is_string($partnerId) || ! hash_equals($transaction->reference, $partnerId)) {
            return response()->json([
                'ok' => false,
                'message' => 'La référence KKiaPay ne correspond pas à ce dépôt. Aucun solde n’a été crédité.',
            ], 422);
        }

        try {
            DB::transaction(function () use ($transaction, $data, $verified): void {
                $lockedTransaction = Transaction::query()->lockForUpdate()->findOrFail($transaction->id);

                if ($lockedTransaction->status === 'completed') {
                    return;
                }

                if ($lockedTransaction->status !== 'pending' || $lockedTransaction->provider_reference !== null) {
                    throw ValidationException::withMessages(['payment' => 'Ce dépôt a déjà été traité.']);
                }

                $wallet = Wallet::query()
                    ->where('user_id', $lockedTransaction->recipient_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $wallet->balance_minor += $lockedTransaction->amount_minor;
                $wallet->save();

                $lockedTransaction->forceFill([
                    'status' => 'completed',
                    'provider_reference' => $data['provider_transaction_id'],
                    'description' => 'Dépôt KKiaPay Sandbox confirmé',
                    'completed_at' => now(),
                    'metadata' => [
                        'environment' => 'sandbox',
                        'method' => $verified['method'] ?? null,
                    ],
                ])->save();
            }, attempts: 3);
        } catch (QueryException) {
            return response()->json([
                'ok' => false,
                'message' => 'Cette référence de paiement a déjà été utilisée. Le dépôt n’a pas été crédité deux fois.',
            ], 422);
        }

        return response()->json(['ok' => true, 'message' => 'Dépôt simulé et confirmé. Ton portefeuille a été crédité.']);
    }

    private function isConfigured(): bool
    {
        return (bool) config('services.kkiapay.sandbox')
            && filled(config('services.kkiapay.public_key'))
            && filled(config('services.kkiapay.private_key'))
            && filled(config('services.kkiapay.secret'));
    }
}
