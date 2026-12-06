@extends('layouts.shop')

@section('title', 'Reset your password')

@section('content')
    <section class="section-sm">
        <div class="container" style="max-width:520px">
            <span class="eyebrow">Account help</span>
            <h1 style="font-size:2.6rem">Forgot your password?</h1>
            <p class="muted">Enter the email address on your account and we will send you a link to choose a new password.</p>

            <form action="{{ route('password.email') }}" method="POST" data-loading novalidate style="margin-top:28px">
                @csrf
                <div class="field">
                    <label for="forgot-email">Email address</label>
                    <input id="forgot-email" class="input @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                    @error('email')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="btn btn-block">Send reset link</button>
            </form>
            <p class="auth-switch"><a href="{{ route('login') }}">Back to sign in</a></p>
        </div>
    </section>
@endsection
