<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isAdministrator(), 403, 'Les comptes administrateur ne peuvent pas être modifiés ici.');
        abort_if($request->user()->is($user), 422, 'Vous ne pouvez pas modifier votre propre compte.');

        $data = $request->validate([
            'account_status' => ['required', Rule::in(['pending_review', 'active', 'suspended'])],
        ]);

        $previousStatus = $user->account_status;
        $user->forceFill(['account_status' => $data['account_status']])->save();

        Log::notice('B Money admin changed account status', [
            'admin_user_id' => $request->user()->id,
            'target_user_id' => $user->id,
            'from' => $previousStatus,
            'to' => $data['account_status'],
            'ip' => $request->ip(),
        ]);

        return back()->with('status', 'Statut du compte mis à jour.');
    }
}
