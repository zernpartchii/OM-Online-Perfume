@extends('layouts.shop')

@section('title', ($initial ?? 'login') === 'register' ? 'Create account' : 'Sign in')

@section('content')
    <section class="auth-page">
        <aside class="modal-aside">
            <img src="{{ asset('assets/image/slider/slider1.jpg') }}" alt="">
            <span class="eyebrow">Welcome back</span>
            <h3>Sign in to continue your fragrance journey</h3>
            <ul>
                <li><i class="bi bi-check2" aria-hidden="true"></i> Your shopping bag is kept when you sign in</li>
                <li><i class="bi bi-check2" aria-hidden="true"></i> Track orders and manage addresses</li>
            </ul>
        </aside>
        <div class="auth-main">
            <div class="auth-card">
                @include('partials.shop.auth-forms', ['context' => 'page', 'initial' => $initial ?? 'login'])
            </div>
        </div>
    </section>
@endsection
