@extends('account.layout')

@section('title', 'Profile & security')
@section('heading', 'Profile & security')
@section('crumb', 'Profile')

@section('account')
    <div class="panel">
        <div class="panel-head"><h2>Personal details</h2></div>
        <form action="{{ route('updateProfile') }}" method="POST" data-loading novalidate>
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="field span-2">
                    <label for="p-name">Full name</label>
                    <input id="p-name" class="input @error('name') is-invalid @enderror" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" required>
                    @error('name')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="p-email">Email address</label>
                    <input id="p-email" class="input @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email', $user->email) }}" autocomplete="email" required>
                    @error('email')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="p-phone">Contact number</label>
                    <input id="p-phone" class="input @error('phone') is-invalid @enderror" type="tel" name="phone" value="{{ old('phone', $user->phone !== '9876543210' ? $user->phone : '') }}" autocomplete="tel" required>
                    @error('phone')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>
            <button type="submit" class="btn">Save details</button>
        </form>
    </div>

    <div class="panel">
        <div class="panel-head"><h2>Change password</h2></div>
        <form action="{{ route('updateAccount') }}" method="POST" data-loading novalidate style="max-width:520px">
            @csrf
            @method('PUT')
            <div class="field">
                <label for="p-current">Current password</label>
                <div class="input-group">
                    <input id="p-current" class="input @error('current_password') is-invalid @enderror" type="password" name="current_password" autocomplete="current-password" required>
                    <button type="button" class="toggle-password" data-toggle-password aria-label="Show password"><i class="bi bi-eye" aria-hidden="true"></i></button>
                </div>
                @error('current_password')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="p-new">New password</label>
                <div class="input-group">
                    <input id="p-new" class="input @error('password') is-invalid @enderror" type="password" name="password" autocomplete="new-password" required>
                    <button type="button" class="toggle-password" data-toggle-password aria-label="Show password"><i class="bi bi-eye" aria-hidden="true"></i></button>
                </div>
                <span class="field-hint">At least 8 characters, with letters and numbers.</span>
                @error('password')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="p-new2">Confirm new password</label>
                <div class="input-group">
                    <input id="p-new2" class="input" type="password" name="password_confirmation" autocomplete="new-password" required>
                    <button type="button" class="toggle-password" data-toggle-password aria-label="Show password"><i class="bi bi-eye" aria-hidden="true"></i></button>
                </div>
            </div>
            <button type="submit" class="btn">Update password</button>
        </form>
    </div>
@endsection
