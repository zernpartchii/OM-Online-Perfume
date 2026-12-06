@extends('layouts.shop')

@section('title', 'Choose a new password')

@section('content')
    <section class="section-sm">
        <div class="container" style="max-width:520px">
            <span class="eyebrow">Account help</span>
            <h1 style="font-size:2.6rem">Choose a new password</h1>

            <form action="{{ route('password.update') }}" method="POST" data-loading novalidate style="margin-top:28px">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="field">
                    <label for="reset-email">Email address</label>
                    <input id="reset-email" class="input @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email', $email) }}" autocomplete="email" required>
                    @error('email')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="reset-password">New password</label>
                    <div class="input-group">
                        <input id="reset-password" class="input @error('password') is-invalid @enderror" type="password" name="password" autocomplete="new-password" required>
                        <button type="button" class="toggle-password" data-toggle-password aria-label="Show password"><i class="bi bi-eye" aria-hidden="true"></i></button>
                    </div>
                    <span class="field-hint">At least 8 characters, with letters and numbers.</span>
                    @error('password')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="reset-password2">Confirm new password</label>
                    <div class="input-group">
                        <input id="reset-password2" class="input" type="password" name="password_confirmation" autocomplete="new-password" required>
                        <button type="button" class="toggle-password" data-toggle-password aria-label="Show password"><i class="bi bi-eye" aria-hidden="true"></i></button>
                    </div>
                </div>
                <button type="submit" class="btn btn-block">Reset password</button>
            </form>
        </div>
    </section>
@endsection
