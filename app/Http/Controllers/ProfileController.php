<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return view('profile.guest');
        }

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validateWithBag('profile', [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($user->id),
            ],

            'whatsapp' => [
                'nullable',
                'string',
                'max:20',
            ],
        ]);

        $user->update($validated);

        $user->refresh();

        // Respons AJAX untuk pembaruan profil.
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Profil berhasil diperbarui.',

                'user' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'whatsapp' => $user->whatsapp,

                    'initials' => mb_strtoupper(
                        mb_substr($user->name, 0, 2)
                    ),
                ],
            ]);
        }

        return redirect()
            ->route('profile.edit')
            ->with(
                'success',
                'Profil berhasil diperbarui.'
            );
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validateWithBag(
            'password',
            [
                'current_password' => [
                    'required',
                    'current_password',
                ],

                'password' => [
                    'required',
                    'string',
                    'min:8',
                    'confirmed',
                ],
            ]
        );

        // Kata sandi disimpan dalam bentuk hash.
        $request->user()->update([
            'password' => Hash::make(
                $validated['password']
            ),
        ]);

        // Respons AJAX untuk pembaruan kata sandi.
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kata sandi berhasil diperbarui.',
            ]);
        }

        return redirect()
            ->route('profile.edit')
            ->with(
                'success',
                'Kata sandi berhasil diperbarui.'
            );
    }
}
