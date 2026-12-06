@extends('layouts.shop')

@section('title', 'Checkout')

@php
    $currency = config('shop.currency');
    $prefill = [
        'address_line' => old('address_line', $default->address_line ?? ''),
        'city' => old('city', $default->city ?? ''),
        'province' => old('province', $default->province ?? ''),
        'postal_code' => old('postal_code', $default->postal_code ?? ''),
    ];
@endphp

@section('content')
    <section class="page-head" style="padding:36px 0 28px">
        <div class="container">
            <div class="steps" aria-label="Checkout progress">
                <a href="{{ route('cart.index') }}">Bag</a> <i class="bi bi-chevron-right" aria-hidden="true"></i>
                <span class="on">Details &amp; payment</span> <i class="bi bi-chevron-right" aria-hidden="true"></i>
                <span>Confirmation</span>
            </div>
        </div>
    </section>

    <div class="container">
        <form action="{{ route('checkout.place') }}" method="POST" class="checkout-layout" data-loading novalidate>
            @csrf
            <div>
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
                        <div>
                            <strong>Please review your order:</strong>
                            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    </div>
                @endif

                {{-- Customer --}}
                <div class="checkout-step">
                    <h2><span class="num">1</span> Customer information</h2>
                    <div class="form-grid">
                        <div class="field span-2">
                            <label for="co-name">Full name</label>
                            <input id="co-name" class="input @error('name') is-invalid @enderror" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" required>
                            @error('name')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="co-email">Email address</label>
                            <input id="co-email" class="input @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email', $user->email) }}" autocomplete="email" required>
                            @error('email')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="co-phone">Contact number</label>
                            <input id="co-phone" class="input @error('phone') is-invalid @enderror" type="tel" name="phone" value="{{ old('phone', $default->phone ?? ($user->phone && $user->phone !== '9876543210' ? $user->phone : '')) }}" autocomplete="tel" inputmode="tel" required>
                            @error('phone')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                {{-- Delivery --}}
                <div class="checkout-step">
                    <h2><span class="num">2</span> Delivery</h2>

                    @if ($addresses->isNotEmpty())
                        <span class="label">Saved addresses</span>
                        <div class="saved-addresses">
                            @foreach ($addresses as $address)
                                <label class="radio-card">
                                    <input type="radio" name="saved_address" value="{{ $address->id }}" @checked($default && $default->id === $address->id && !old('address_line'))
                                        data-address="{{ json_encode(['address_line' => $address->address_line, 'city' => $address->city, 'province' => $address->province, 'postal_code' => $address->postal_code, 'phone' => $address->phone, 'name' => $address->recipient_name]) }}">
                                    <span class="dot" aria-hidden="true"></span>
                                    <span>
                                        <span class="title">{{ $address->label ?: $address->recipient_name }}</span>
                                        <span class="desc" style="display:block">{{ $address->single_line }}</span>
                                    </span>
                                </label>
                            @endforeach
                            <label class="radio-card">
                                <input type="radio" name="saved_address" value="new">
                                <span class="dot" aria-hidden="true"></span>
                                <span><span class="title">New address</span><span class="desc" style="display:block">Deliver somewhere else</span></span>
                            </label>
                        </div>
                    @endif

                    <div class="form-grid">
                        <div class="field span-2">
                            <label for="co-address">Complete delivery address</label>
                            <input id="co-address" class="input @error('address_line') is-invalid @enderror" name="address_line" value="{{ $prefill['address_line'] }}" placeholder="House no., street, barangay" autocomplete="street-address" required>
                            @error('address_line')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="co-city">City / Municipality</label>
                            <input id="co-city" class="input @error('city') is-invalid @enderror" name="city" value="{{ $prefill['city'] }}" autocomplete="address-level2" required>
                            @error('city')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="co-province">Province</label>
                            <input id="co-province" class="input @error('province') is-invalid @enderror" name="province" value="{{ $prefill['province'] }}" autocomplete="address-level1" required>
                            @error('province')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="co-postal">Postal code</label>
                            <input id="co-postal" class="input @error('postal_code') is-invalid @enderror" name="postal_code" value="{{ $prefill['postal_code'] }}" autocomplete="postal-code" inputmode="numeric" required>
                            @error('postal_code')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field span-2">
                            <label for="co-notes">Delivery instructions <span class="optional">(optional)</span></label>
                            <textarea id="co-notes" class="textarea" name="delivery_notes" rows="3" maxlength="500" placeholder="Landmarks, gate code, preferred delivery time…">{{ old('delivery_notes') }}</textarea>
                        </div>
                    </div>
                    <label class="check">
                        <input type="checkbox" name="save_address" value="1" @checked(old('save_address', $addresses->isEmpty()))>
                        <span class="box" aria-hidden="true"></span>
                        Save this address to my account
                    </label>
                </div>

                {{-- Payment --}}
                <div class="checkout-step">
                    <h2><span class="num">3</span> Payment method</h2>
                    <div style="display:grid;gap:12px">
                        @foreach ($paymentMethods as $key => $method)
                            <label class="radio-card">
                                <input type="radio" name="payment_method" value="{{ $key }}" @checked(old('payment_method', array_key_first($paymentMethods)) === $key) required>
                                <span class="dot" aria-hidden="true"></span>
                                <span>
                                    <span class="title">{{ $method['label'] }}</span>
                                    <span class="desc" style="display:block">{{ $method['description'] }}</span>
                                </span>
                                <i class="bi {{ $method['icon'] }}" aria-hidden="true"></i>
                            </label>
                        @endforeach
                    </div>
                    @error('payment_method')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>

            {{-- Summary --}}
            <aside class="summary" aria-label="Order summary">
                <div style="display:flex;justify-content:space-between;align-items:baseline">
                    <h2>Your order</h2>
                    <a href="{{ route('cart.index') }}" class="small" style="border-bottom:1px solid currentColor">Edit bag</a>
                </div>
                <div class="summary-items">
                    @foreach ($lines as $line)
                        <div class="summary-item">
                            <div class="thumb">
                                <img src="{{ $line->item->image_url }}" alt="" loading="lazy">
                                <span class="qty-badge">{{ $line->qty }}</span>
                            </div>
                            <div>
                                <strong>{{ $line->item->item }}</strong>
                                <span>{{ implode(' · ', array_filter([$line->item->brand, $line->item->spec_line])) ?: 'Qty ' . $line->qty }}</span>
                                @unless ($line->available)
                                    <span style="display:block;color:var(--danger)">{{ $line->item->qty > 0 ? 'Only ' . $line->item->qty . ' available' : 'Out of stock' }}</span>
                                @endunless
                            </div>
                            <span class="small">{{ $currency }}{{ number_format($line->line_total, 2) }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="summary-row"><span>Subtotal · {{ $totals['count'] }} {{ Str::plural('item', $totals['count']) }}</span><span>{{ $currency }}{{ number_format($totals['subtotal'], 2) }}</span></div>
                <div class="summary-row"><span>Shipping</span><span>{{ $totals['shipping'] > 0 ? $currency . number_format($totals['shipping'], 2) : 'Free' }}</span></div>
                @if ($totals['discount'] > 0)
                    <div class="summary-row"><span>Discount</span><span>&minus;{{ $currency }}{{ number_format($totals['discount'], 2) }}</span></div>
                @endif
                <div class="summary-row total"><span>Total</span><span>{{ $currency }}{{ number_format($totals['total'], 2) }}</span></div>

                <button type="submit" class="btn btn-block" @disabled($totals['has_unavailable'])>Place order</button>
                @if ($totals['has_unavailable'])
                    <p class="note-text" style="color:var(--danger)"><i class="bi bi-exclamation-circle"></i> Update your bag — some items are no longer available in that quantity.</p>
                @endif
                <p class="note-text"><i class="bi bi-shield-lock" aria-hidden="true"></i> Prices and stock are confirmed when you place your order.</p>
            </aside>
        </form>
    </div>
@endsection
