<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt.
     */
    public function __invoke(Request $request): RedirectResponse|View
    {
        if ($request->user()->hasVerifiedEmail()) {
            // Redirect berdasarkan role pengguna
            if ($request->user()->role === 'admin') {
                return redirect()->intended(route('home', absolute: false));
            } else {
                return redirect()->intended(route('mahasiswa.dashboard', absolute: false));
            }
        } else {
            return view('auth.verify-email');
        }
    }
}
