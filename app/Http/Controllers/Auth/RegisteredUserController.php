<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $phone = preg_replace('/[\s().-]/', '', (string) $request->input('phone'));
        $request->merge(['phone' => $phone]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:24', 'regex:/^\+?[0-9]{7,23}$/', 'unique:users,phone'],
            'password' => ['required', 'confirmed', Password::min(12)->letters()->mixedCase()->numbers()->symbols()],
        ]);

        $user = DB::transaction(function () use ($data): User {
            $user = User::create([
                'name' => $data['name'],
                'email' => mb_strtolower($data['email']),
                'phone' => $data['phone'],
                'personal_id' => 'BM-'.Str::upper(Str::random(10)),
                'password' => Hash::make($data['password']),
                'role' => 'customer',
                'account_status' => 'pending_review',
            ]);

            $user->wallet()->create([
                'number' => $user->phone,
                'currency' => 'XOF',
                'balance_minor' => 0,
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('client.home')->with('status', 'Compte créé. Votre profil est en attente de vérification.');
    }
}

