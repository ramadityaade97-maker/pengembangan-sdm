<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     *
     * The errors go into the "updatePassword" bag rather than the default one, so
     * a failed submission does not light up unrelated forms on the same page.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ], [
            'current_password.current_password' => 'Kata sandi sekarang salah.',
            'current_password.required' => 'Masukkan kata sandi sekarang.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.confirmed' => 'Ulangi kata sandi tidak sama.',
        ]);

        /* Anyone holding a stolen session cookie would keep their access after a
           password change, so drop the other sessions. This must run before the
           update: logoutOtherDevices() re-checks the password it is given against
           the hash still in the database, so it wants the old one. Called after
           the update it would be comparing the new password with itself and the
           check would pass without meaning anything.

           The current session stays signed in - otherwise saving the form would
           throw the user straight back to the login page. */
        Auth::logoutOtherDevices($validated['current_password']);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated');
    }
}
