@extends('layouts.admin')

@section('title', 'Account settings')

@section('content')
    <x-admin.page-header title="Account settings" description="Update the details and password you use to sign in to the admin."
        :breadcrumbs="['Account settings' => null]" />

    <div class="grid grid-2" style="align-items:start">
        <form class="card" action="{{ route('updateProfile') }}" method="POST" data-loading>
            @csrf
            @method('PUT')
            <div class="card-header">
                <div>
                    <h2 class="card-title">Profile</h2>
                    <p class="card-subtitle">Your name appears in the admin header.</p>
                </div>
            </div>
            <div class="card-body">
                <div class="form-grid" style="grid-template-columns:minmax(0,1fr)">
                    <div class="field">
                        <label for="s-name">Full name<span class="req" aria-hidden="true">*</span></label>
                        <input id="s-name" name="name" class="input @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required maxlength="120" autocomplete="name">
                        @error('name')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="s-email">Email address<span class="req" aria-hidden="true">*</span></label>
                        <input id="s-email" type="email" name="email" class="input @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="email">
                        @error('email')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="s-phone">Contact number<span class="req" aria-hidden="true">*</span></label>
                        <input id="s-phone" type="tel" name="phone" class="input @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" required maxlength="20" autocomplete="tel" placeholder="0917 123 4567">
                        @error('phone')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>
            <div class="card-footer" style="display:flex;justify-content:flex-end;gap:8px">
                <button type="reset" class="btn btn-ghost">Reset</button>
                <button type="submit" class="btn btn-primary">Save profile</button>
            </div>
        </form>

        <form class="card" action="{{ route('updateAccount') }}" method="POST" data-loading>
            @csrf
            @method('PUT')
            <div class="card-header">
                <div>
                    <h2 class="card-title">Password</h2>
                    <p class="card-subtitle">At least 8 characters, with letters and numbers.</p>
                </div>
            </div>
            <div class="card-body">
                <div class="form-grid" style="grid-template-columns:minmax(0,1fr)">
                    <div class="field">
                        <label for="s-current">Current password<span class="req" aria-hidden="true">*</span></label>
                        <input id="s-current" type="password" name="current_password" class="input @error('current_password') is-invalid @enderror" required autocomplete="current-password">
                        @error('current_password')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="s-new">New password<span class="req" aria-hidden="true">*</span></label>
                        <input id="s-new" type="password" name="password" class="input @error('password') is-invalid @enderror" required minlength="8" autocomplete="new-password">
                        @error('password')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="s-confirm">Confirm new password<span class="req" aria-hidden="true">*</span></label>
                        <input id="s-confirm" type="password" name="password_confirmation" class="input" required minlength="8" autocomplete="new-password">
                    </div>
                </div>
            </div>
            <div class="card-footer" style="display:flex;justify-content:flex-end">
                <button type="submit" class="btn btn-primary">Change password</button>
            </div>
        </form>
    </div>
@endsection
