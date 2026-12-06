<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class WalletTransferController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $recipientNumber = preg_replace('/[\s().-]/', '', (string) $request->input('recipient_number'));
        $request->merge(['recipient_number' => $recipientNumber]);

        $data = $request->validate([
            'recipient_number' => ['required', 'string', 'max:24', 'exists:wallets,number'],
            'amount' => ['required', 'integer', 'min:1', 'max:100000000'],
            'message' => ['nullable', 'string', 'max:160'],
        ]);

        $senderId = $request->user()->id;

        DB::transaction(function () use ($data, $senderId): void {
            $recipientWallet = Wallet::query()->where('number', $data['recipient_number'])->firstOrFail();
            $recipientId = $recipientWallet->user_id;

            if ($senderId === $recipientId) {
                throw ValidationException::withMessages([
                    'recipient_number' => 'Tu ne peux pas envoyer de l’argent à ton propre compte.',
                ]);
            }

            // Verrouille les comptes dans un ordre fixe pour éviter les conflits avec un changement de statut simultané.
            $users = User::query()
                ->whereIn('id', [$senderId, $recipientId])
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $sender = $users->get($senderId);
            $recipient = $users->get($recipientId);

            if (! $sender || $sender->account_status !== 'active') {
                throw ValidationException::withMessages([
                    'transfer' => 'Ton compte doit être actif pour envoyer de l’argent.',
                ]);
            }

            if (! $recipient || $recipient->account_status !== 'active') {
                throw ValidationException::withMessages([
                    'recipient_number' => 'Ce compte B Money n’est pas actif.',
                ]);
            }

            $wallets = Wallet::query()
                ->whereIn('user_id', [$senderId, $recipientId])
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('user_id');

            $senderWallet = $wallets->get($senderId);
            $recipientWallet = $wallets->get($recipientId);
            $amount = (int) $data['amount'];

            if (! $senderWallet || ! $recipientWallet) {
                throw ValidationException::withMessages([
                    'transfer' => 'Un portefeuille est indisponible. Réessaie plus tard.',
                ]);
            }

            if ($senderWallet->currency !== $recipientWallet->currency) {
                throw ValidationException::withMessages([
                    'transfer' => 'Les deux portefeuilles doivent utiliser la même devise.',
                ]);
            }

            if ($senderWallet->balance_minor < $amount) {
                throw ValidationException::withMessages([
                    'amount' => 'Le solde disponible est insuffisant.',
                ]);
            }

            $senderWallet->balance_minor -= $amount;
            $recipientWallet->balance_minor += $amount;
            $senderWallet->save();
            $recipientWallet->save();

            Transaction::query()->create([
                'reference' => 'BM-'.Str::upper(Str::random(20)),
                'type' => 'transfer',
                'status' => 'completed',
                'sender_id' => $senderId,
                'recipient_id' => $recipientId,
                'amount_minor' => $amount,
                'currency' => $senderWallet->currency,
                'channel' => 'b_money',
                'description' => filled($data['message'] ?? null) ? trim($data['message']) : null,
                'completed_at' => now(),
            ]);
        }, attempts: 3);

        return redirect()->route('client.home')->with('status', 'Transfert effectué. Le destinataire verra le montant, ton nom, le message et la référence dans son historique.');
    }
}
