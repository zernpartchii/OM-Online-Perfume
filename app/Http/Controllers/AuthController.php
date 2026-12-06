<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\CartService;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(private CartService $cart)
    {
    }

    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            return redirect()->to($this->homeFor(Auth::user()));
        }
        $this->rememberRedirect($request);

        return view('auth.login');
    }

    public function showRegister(Request $request)
    {
        if (Auth::check()) {
            return redirect()->to($this->homeFor(Auth::user()));
        }
        $this->rememberRedirect($request);

        return view('auth.login', ['initial' => 'register']);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [], ['email' => 'email address']);

        $this->rememberRedirect($request);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'These credentials do not match our records.',
            ]);
        }

        $request->session()->regenerate();
        $user = Auth::user();

        if ($user->isAdmin()) {
            Session::put('adminName', $user->name);
            Session::flash('info', 'Welcome Admin! ' . strtok($user->name, ' '));

            return $this->authenticated($request, route('dashboard'));
        }

        Session::put('user_id', $user->id);
        $this->cart->mergeGuestCartInto($user);
        Session::flash('success', 'Welcome back, ' . strtok($user->name, ' ') . '.');

        return $this->authenticated($request, redirect()->intended(route('index'))->getTargetUrl());
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email:rfc|max:255|unique:users,email',
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9][0-9\s\-()]{6,18}$/'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->numbers()],
            'terms' => 'accepted',
        ], [
            'phone.regex' => 'Please enter a valid contact number.',
            'terms.accepted' => 'Please accept the Terms and Conditions to continue.',
        ], [
            'email' => 'email address',
            'phone' => 'contact number',
        ]);

        $this->rememberRedirect($request);

        $user = User::create([
            'name' => trim($data['name']),
            'email' => strtolower(trim($data['email'])),
            'phone' => trim($data['phone']),
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        Session::put('user_id', $user->id);
        $this->cart->mergeGuestCartInto($user);
        Session::flash('success', 'Welcome to ' . config('shop.name') . ', ' . strtok($user->name, ' ') . '.');

        return $this->authenticated($request, redirect()->intended(route('index'))->getTargetUrl());
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('index')->with('success', 'You have been signed out.');
    }

    /* ----------------------------------------------------------------- */
    /* Password reset                                                    */
    /* ----------------------------------------------------------------- */

    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email'], [], ['email' => 'email address']);

        try {
            Password::sendResetLink($request->only('email'));
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->with('fail', 'We could not send the email right now. Please try again later.');
        }

        // Same answer whether or not the address exists, so accounts cannot be discovered.
        return back()->with('success', 'If an account exists for that email, a password reset link is on its way.');
    }

    public function showReset(Request $request, string $token)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->numbers()],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', 'Your password has been reset. Please sign in.');
        }

        return back()->withInput($request->only('email'))->withErrors(['email' => __($status)]);
    }

    /* ----------------------------------------------------------------- */

    private function authenticated(Request $request, string $url)
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'redirect' => $url]);
        }

        return redirect()->to($url);
    }

    /** Accept an on-site path to continue to after signing in (e.g. /checkout). */
    private function rememberRedirect(Request $request): void
    {
        $target = $request->input('redirect');
        if (is_string($target) && Str::startsWith($target, '/') && !Str::startsWith($target, '//')) {
            $request->session()->put('url.intended', url($target));
        }
    }

    private function homeFor(User $user): string
    {
        return $user->isAdmin() ? route('dashboard') : route('account.dashboard');
    }
}
