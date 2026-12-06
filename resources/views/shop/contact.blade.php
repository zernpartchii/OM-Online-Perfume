@extends('layouts.shop')

@section('title', 'Contact')

@php $contact = config('shop.contact'); @endphp

@section('content')
    <section class="page-head">
        <div class="container">
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a><span aria-hidden="true">/</span><span>Contact</span>
            </nav>
            <h1>Contact us</h1>
            <p>Questions about a fragrance or an order? Send us a message and our team will get back to you.</p>
        </div>
    </section>

    <div class="container">
        <div class="contact-grid">
            <div>
                <span class="eyebrow">We're here to help</span>
                <h2>Talk to the boutique</h2>
                <p class="muted">For order questions, include your order number (for example OM-000123) so we can help faster. Signed-in customers can also follow their orders from their account.</p>
                <ul class="contact-list">
                    @auth
                        <li><i class="bi bi-receipt" aria-hidden="true"></i><div><strong>Your orders</strong><br><a href="{{ route('account.orders') }}" class="muted">View order history</a></div></li>
                    @endauth
                    @if ($contact['email'])
                        <li><i class="bi bi-envelope" aria-hidden="true"></i><div><strong>Email</strong><br><a href="mailto:{{ $contact['email'] }}" class="muted">{{ $contact['email'] }}</a></div></li>
                    @endif
                    @if ($contact['phone'])
                        <li><i class="bi bi-telephone" aria-hidden="true"></i><div><strong>Phone</strong><br><a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact['phone']) }}" class="muted">{{ $contact['phone'] }}</a></div></li>
                    @endif
                    @if ($contact['address'])
                        <li><i class="bi bi-geo-alt" aria-hidden="true"></i><div><strong>Visit</strong><br><span class="muted">{{ $contact['address'] }}</span></div></li>
                    @endif
                </ul>
            </div>

            <div class="panel" style="margin:0">
                <form action="{{ auth()->check() ? route('sendMessage') : route('sendMessageGuest') }}" method="POST" enctype="multipart/form-data" data-loading>
                    @csrf
                    <div class="form-grid">
                        <div class="field span-2">
                            <label for="c-name">Full name</label>
                            <input id="c-name" class="input" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required autocomplete="name">
                        </div>
                        <div class="field">
                            <label for="c-email">Email address</label>
                            <input id="c-email" class="input" type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" required autocomplete="email">
                        </div>
                        <div class="field">
                            <label for="c-phone">Contact number</label>
                            <input id="c-phone" class="input" type="tel" name="phone" value="{{ old('phone') }}" required autocomplete="tel">
                        </div>
                        <div class="field span-2">
                            <label for="c-message">Message</label>
                            <textarea id="c-message" class="textarea" name="comment" rows="5" required>{{ old('comment') }}</textarea>
                        </div>
                        <div class="field span-2">
                            <label for="c-image">Attachment <span class="optional">(an image, e.g. a photo of your order)</span></label>
                            <input id="c-image" class="input" type="file" name="image" accept="image/*" required style="padding:10px">
                            <span class="field-hint">Required — please attach an image related to your message.</span>
                        </div>
                    </div>
                    <button type="submit" class="btn">Send message</button>
                </form>
            </div>
        </div>
    </div>
@endsection
