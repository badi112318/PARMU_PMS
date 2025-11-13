<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request)
    {
        $errors = [];

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            // Email does not exist → add both errors
            $errors['email'] = __('Invalid email');
            $errors['password'] = __('Invalid password');
        } else {
            // Check hashed password
            if (!Hash::check($request->password, $user->password)) {
                // Fallback: check plain password
                if (empty($user->plain_password) || $user->plain_password !== $request->password) {
                    $errors['password'] = __('Invalid password');
                }
            }
        }

        // If there are errors, throw them together
        if (!empty($errors)) {
            throw ValidationException::withMessages($errors);
        }

        // Login user
        Auth::login($user, $request->boolean('remember'));

        // Update last login timestamp
        $user->last_login = now();
        // If plain password was used, update hashed password
        if (!empty($user->plain_password) && $user->plain_password === $request->password) {
            $user->password = Hash::make($request->password);
            $user->plain_password = null;
        }
        $user->save();

        // Regenerate session to prevent session fixation
        $request->session()->regenerate();

        // Redirect to intended page (dashboard)
        return redirect()->intended(route('index'));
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
