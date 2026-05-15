<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
      $request->validate([
    'name' => 'required|string|max:255', // ✨ Fixed from max|255 to max:255
    'email' => 'required|string|lowercase|email|max:255|unique:'.User::class,
    'password' => ['required', 'confirmed', Rules\Password::defaults()],
]);

        // 1. Safe structural model instantiation
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            // By default, new registrations are set to 'pending'
            'status' => 'pending', 
        ]);

        event(new Registered($user));

        // 🛑 THE FIX: Instead of Auth::login($user), we skip logging them in!
        // We redirect them to the login screen with a clean notification signal flag.
        return redirect()->route('login')->with('account_created_pending', true);
    }
}