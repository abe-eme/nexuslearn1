<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException; // Ensure this line is at the top
use Inertia\Inertia;
use Inertia\Response;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => session('status'),
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Run the default credentials authentication check
        $request->authenticate();

        // 2. Check the user profile status right after they authenticate
        $user = Auth::user();
        if ($user->status === 'pending') {
            // Log them out immediately to kill the session
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // 🛑 THE SECURITY LOCK: Throw the message that triggers your beautiful frontend modal
            throw ValidationException::withMessages([
                'status' => 'Your account is currently pending administrative approval.',
            ]);
        }

        // 3. If they are active/approved, let them move into the dashboard smoothly
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}