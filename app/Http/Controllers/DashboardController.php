<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function customer(Request $request): View
    {
        $user = $request->user()->load('wallet');
        $transactions = Transaction::query()->with(['sender', 'recipient'])
            ->where('sender_id', $user->id)
            ->orWhere('recipient_id', $user->id)
            ->latest()
            ->paginate(10);

        $kkiapayConfigured = config('services.kkiapay.sandbox')
            && filled(config('services.kkiapay.public_key'))
            && filled(config('services.kkiapay.private_key'))
            && filled(config('services.kkiapay.secret'));

        return view('client', compact('user', 'transactions', 'kkiapayConfigured'));
    }

    public function administration(): View
    {
        $users = User::query()->with('wallet')->latest()->paginate(15, ['*'], 'users_page');
        $transactions = Transaction::query()->with(['sender', 'recipient'])->latest()->limit(20)->get();

        return view('admin', [
            'users' => $users,
            'transactions' => $transactions,
            'userCount' => User::count(),
            'pendingCount' => User::where('account_status', 'pending_review')->count(),
            'transactionCount' => Transaction::count(),
        ]);
    }
}



