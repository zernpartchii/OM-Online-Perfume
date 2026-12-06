@extends('layouts.shop')

@section('title', 'About us')

@section('content')
    <section class="page-head">
        <div class="container">
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a><span aria-hidden="true">/</span><span>About</span>
            </nav>
            <h1>About {{ config('shop.name') }}</h1>
            <p>A small boutique for people who choose fragrance with care.</p>
        </div>
    </section>

    <section class="section">
        <div class="container split">
            <div class="split-media reveal">
                <img src="{{ asset('assets/image/slider/slider1.jpg') }}" alt="" loading="lazy">
            </div>
            <div class="prose reveal">
                <span class="eyebrow">Our approach</span>
                <h2 style="margin-top:0">Fragrance, chosen thoughtfully</h2>
                <p>A perfume is personal. It should suit the moment, the season and the person wearing it. That is why every fragrance in our boutique comes with as much detail as we can share: the house, the concentration, the bottle size, and — wherever the house provides them — its top, heart and base notes.</p>
                <p>Browse at your own pace and fill your bag without signing up. When you are ready, create an account at checkout so you can track your order, save your delivery addresses and keep a wishlist for next time.</p>
                <div class="hero-actions" style="margin-top:32px">
                    <a href="{{ route('shop.catalog') }}" class="btn">Explore the collection</a>
                    <a href="{{ route('contact') }}" class="btn btn-outline">Get in touch</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-alt">
        <div class="container">
            <div class="values" style="border:0">
                <div class="value"><i class="bi bi-droplet-half" aria-hidden="true"></i><div><strong>Clear information</strong><span>Notes, concentration and size shown wherever supplied — never guessed.</span></div></div>
                <div class="value"><i class="bi bi-bag-check" aria-hidden="true"></i><div><strong>Easy shopping</strong><span>No account needed until checkout; your bag is always kept.</span></div></div>
                <div class="value"><i class="bi bi-truck" aria-hidden="true"></i><div><strong>Order tracking</strong><span>See each step from placement to delivery in your account.</span></div></div>
                <div class="value"><i class="bi bi-chat-heart" aria-hidden="true"></i><div><strong>Honest reviews</strong><span>Only customers who received their order can review.</span></div></div>
            </div>
        </div>
    </section>
@endsection
