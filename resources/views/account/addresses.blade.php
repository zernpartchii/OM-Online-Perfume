@extends('account.layout')

@section('title', 'Addresses')
@section('heading', 'Saved addresses')
@section('crumb', 'Addresses')

@php
    $editing = old('_address_id');
@endphp

@section('account')
    <div class="panel">
        <div class="panel-head">
            <h2>Your addresses</h2>
        </div>
        @if ($addresses->isEmpty())
            <p class="muted">You have no saved addresses yet. Add one below — it will be ready at checkout.</p>
        @else
            <div class="address-grid">
                @foreach ($addresses as $address)
                    <div class="address-card {{ $address->is_default ? 'is-default' : '' }}">
                        <div style="display:flex;justify-content:space-between;gap:10px;align-items:baseline">
                            <strong>{{ $address->label ?: 'Address' }}</strong>
                            @if ($address->is_default)<span class="badge badge-dark">Default</span>@endif
                        </div>
                        <p style="margin:10px 0 0">{{ $address->recipient_name }}<br><span class="muted">{{ $address->single_line }}</span><br><span class="muted">{{ $address->phone }}</span></p>
                        <div class="actions">
                            <details style="width:100%" {{ (string) $editing === (string) $address->id ? 'open' : '' }}>
                                <summary class="btn btn-ghost btn-sm" style="list-style:none;display:inline-flex">Edit</summary>
                                <form action="{{ route('account.addresses.update', $address) }}" method="POST" style="margin-top:16px" data-loading>
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="_address_id" value="{{ $address->id }}">
                                    @include('account.partials.address-fields', ['address' => $address, 'prefix' => 'a' . $address->id, 'useOld' => (string) $editing === (string) $address->id])
                                    <button type="submit" class="btn btn-sm">Save changes</button>
                                </form>
                            </details>
                            @unless ($address->is_default)
                                <form action="{{ route('account.addresses.default', $address) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-ghost btn-sm">Make default</button>
                                </form>
                            @endunless
                            <form action="{{ route('account.addresses.destroy', $address) }}" method="POST" data-confirm="Remove this address?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger-text btn-sm">Remove</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="panel" id="new-address">
        <div class="panel-head"><h2>Add a new address</h2></div>
        <form action="{{ route('account.addresses.store') }}" method="POST" data-loading novalidate>
            @csrf
            @include('account.partials.address-fields', ['address' => null, 'prefix' => 'new', 'useOld' => !$editing])
            <label class="check" style="margin-bottom:20px">
                <input type="checkbox" name="is_default" value="1" @checked($addresses->isEmpty())>
                <span class="box" aria-hidden="true"></span>
                Set as my default address
            </label>
            <button type="submit" class="btn">Save address</button>
        </form>
    </div>
@endsection
