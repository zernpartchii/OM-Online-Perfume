@extends('account.layout')

@section('title', 'Wishlist')
@section('heading', 'Wishlist')
@section('crumb', 'Wishlist')

@section('account')
    @if ($wishlists->isEmpty())
        <div class="empty">
            <i class="bi bi-heart" aria-hidden="true"></i>
            <h3>Your wishlist is empty</h3>
            <p>Tap the heart on any fragrance to keep it here for later.</p>
            <a href="{{ route('shop.catalog') }}" class="btn btn-outline">Explore fragrances</a>
        </div>
    @else
        <div class="product-grid cols-3">
            @foreach ($wishlists as $wishlist)
                <div>
                    @include('partials.shop.product-card', ['item' => $wishlist->item])
                    <form action="{{ route('wishlists.destroy', $wishlist->id) }}" method="POST" style="margin-top:8px">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger-text btn-sm" style="padding-left:0"><i class="bi bi-x" aria-hidden="true"></i> Remove</button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
@endsection
