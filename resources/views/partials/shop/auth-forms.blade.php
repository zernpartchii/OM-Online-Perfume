{{--
    Shared sign-in / create-account forms.
    $initial: 'login' | 'register'   $context: 'modal' | 'page'
--}}
@php
    $initial = $initial ?? 'login';
    $context = $context ?? 'modal';
    $uid = $context;
    $redirectValue = $redirect ?? old('redirect', request('redirect'));
@endphp
<div data-auth-root>
    <div class="auth-tabs" role="tablist">
        <button type="button" class="auth-tab {{ $initial === 'login' ? 'is-active' : '' }}" data-auth-tab="login" role="tab" aria-selected="{{ $initial === 'login' ? 'true' : 'false' }}">Sign in</button>
        <button type="button" class="auth-tab {{ $initial === 'register' ? 'is-active' : '' }}" data-auth-tab="register" role="tab" aria-selected="{{ $initial === 'register' ? 'true' : 'false' }}">Create account</button>
    </div>

    <div class="cart-keep {{ $context === 'modal' ? 'hidden' : (request('redirect') === '/checkout' || str_contains((string) session('url.intended'), '/checkout') ? '' : 'hidden') }}" data-checkout-note>
        <i class="bi bi-bag-check" aria-hidden="true"></i>
        <span>Your shopping bag is saved. Sign in or create an account to continue to checkout.</span>
    </div>

    {{-- Sign in --}}
    <div class="auth-pane {{ $initial === 'login' ? 'is-active' : '' }}" data-auth-pane="login" role="tabpanel">
        <form action="{{ route('loginUser') }}" method="POST" data-auth-form novalidate>
            @csrf
            <input type="hidden" name="redirect" value="{{ $redirectValue }}">
            <div class="alert alert-danger hidden" data-form-alert role="alert"></div>

            <div class="field">
                <label for="{{ $uid }}-login-email">Email address</label>
                <input id="{{ $uid }}-login-email" class="input @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                <span class="field-error {{ $errors->has('email') && $initial === 'login' ? '' : 'hidden' }}" data-error-for="email">{{ $initial === 'login' ? $errors->first('email') : '' }}</span>
            </div>
            <div class="field">
                <label for="{{ $uid }}-login-password">Password</label>
                <div class="input-group">
                    <input id="{{ $uid }}-login-password" class="input" type="password" name="password" autocomplete="current-password" required>
                    <button type="button" class="toggle-password" data-toggle-password aria-label="Show password"><i class="bi bi-eye" aria-hidden="true"></i></button>
                </div>
                <span class="field-error hidden" data-error-for="password"></span>
            </div>
            <div class="auth-row">
                <label class="check">
                    <input type="checkbox" name="remember" value="1">
                    <span class="box" aria-hidden="true"></span>
                    Remember me
                </label>
                <a href="{{ route('password.request') }}" class="small" style="border-bottom:1px solid currentColor">Forgot password?</a>
            </div>
            <button type="submit" class="btn btn-block">Sign in</button>
            <p class="auth-switch">New to {{ config('shop.name') }}? <button type="button" data-auth-switch="register">Create an account</button></p>
        </form>
    </div>

    {{-- Create account --}}
    <div class="auth-pane {{ $initial === 'register' ? 'is-active' : '' }}" data-auth-pane="register" role="tabpanel">
        <form action="{{ route('registerUser') }}" method="POST" data-auth-form novalidate>
            @csrf
            <input type="hidden" name="redirect" value="{{ $redirectValue }}">
            <div class="alert alert-danger hidden" data-form-alert role="alert"></div>

            <div class="field">
                <label for="{{ $uid }}-reg-name">Full name</label>
                <input id="{{ $uid }}-reg-name" class="input" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required>
                <span class="field-error {{ $errors->has('name') ? '' : 'hidden' }}" data-error-for="name">{{ $errors->first('name') }}</span>
            </div>
            <div class="form-grid">
                <div class="field">
                    <label for="{{ $uid }}-reg-email">Email address</label>
                    <input id="{{ $uid }}-reg-email" class="input" type="email" name="email" value="{{ $initial === 'register' ? old('email') : '' }}" autocomplete="email" required>
                    <span class="field-error {{ $errors->has('email') && $initial === 'register' ? '' : 'hidden' }}" data-error-for="email">{{ $initial === 'register' ? $errors->first('email') : '' }}</span>
                </div>
                <div class="field">
                    <label for="{{ $uid }}-reg-phone">Contact number</label>
                    <input id="{{ $uid }}-reg-phone" class="input" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" inputmode="tel" placeholder="09XX XXX XXXX" required>
                    <span class="field-error {{ $errors->has('phone') ? '' : 'hidden' }}" data-error-for="phone">{{ $errors->first('phone') }}</span>
                </div>
            </div>
            <div class="form-grid">
                <div class="field">
                    <label for="{{ $uid }}-reg-password">Password</label>
                    <div class="input-group">
                        <input id="{{ $uid }}-reg-password" class="input" type="password" name="password" autocomplete="new-password" required minlength="8">
                        <button type="button" class="toggle-password" data-toggle-password aria-label="Show password"><i class="bi bi-eye" aria-hidden="true"></i></button>
                    </div>
                    <span class="field-hint">At least 8 characters, with letters and numbers.</span>
                    <span class="field-error {{ $errors->has('password') ? '' : 'hidden' }}" data-error-for="password">{{ $errors->first('password') }}</span>
                </div>
                <div class="field">
                    <label for="{{ $uid }}-reg-password2">Confirm password</label>
                    <div class="input-group">
                        <input id="{{ $uid }}-reg-password2" class="input" type="password" name="password_confirmation" autocomplete="new-password" required>
                        <button type="button" class="toggle-password" data-toggle-password aria-label="Show password"><i class="bi bi-eye" aria-hidden="true"></i></button>
                    </div>
                    <span class="field-error hidden" data-error-for="password_confirmation"></span>
                </div>
            </div>
            <div class="field">
                <label class="check" style="text-transform:none;letter-spacing:0;font-weight:400;font-size:14px">
                    <input type="checkbox" name="terms" value="1" required>
                    <span class="box" aria-hidden="true"></span>
                    <span>I agree to the Terms and Conditions and consent to my details being used to process my orders.</span>
                </label>
                <span class="field-error {{ $errors->has('terms') ? '' : 'hidden' }}" data-error-for="terms">{{ $errors->first('terms') }}</span>
            </div>
            <button type="submit" class="btn btn-block">Create account</button>
            <p class="auth-switch">Already have an account? <button type="button" data-auth-switch="login">Sign in</button></p>
        </form>
    </div>
</div>
