@extends('layouts.admin')

@section('title', 'Edit ' . $item->item)

@section('content')
    <x-admin.page-header :title="$item->item"
        :description="'Product #' . $item->id . ' · last updated ' . ($item->updated_at?->diffForHumans() ?? 'never')"
        :breadcrumbs="['Catalogue' => route('product'), 'Products' => route('product'), 'Edit' => null]">
        <x-slot:badge><x-admin.stock-badge :item="$item" /></x-slot:badge>
        <x-slot:actions>
            <a href="{{ route('shop.product', $item->id) }}" class="btn" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> View in store</a>
            <form action="{{ route('deleteItem', $item->id) }}" method="POST"
                data-confirm="“{{ $item->item }}” will be removed from the store.{{ $item->customer_orders_count ? ' It appears in ' . $item->customer_orders_count . ' order ' . Str::plural('line', $item->customer_orders_count) . ', which will also be removed from order history — consider setting its stock to 0 instead.' : '' }} This can't be undone."
                data-confirm-title="Delete this product?" data-confirm-variant="danger" data-confirm-button="Delete product">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger-ghost"><i class="bi bi-trash3" aria-hidden="true"></i> Delete</button>
            </form>
        </x-slot:actions>
    </x-admin.page-header>

    <form action="{{ route('updateItem', $item->id) }}" method="POST" enctype="multipart/form-data" data-loading>
        @csrf
        @method('PUT')
        @include('admin.partials.product-form', ['item' => $item])

        <div class="form-actions">
            <span class="small muted"><span class="req">*</span> Required</span>
            <div class="right">
                <a href="{{ route('product') }}" class="btn btn-ghost">Cancel</a>
                <button type="reset" class="btn" title="Undo unsaved changes">Reset</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2" aria-hidden="true"></i> Save changes</button>
            </div>
        </div>
    </form>
@endsection
