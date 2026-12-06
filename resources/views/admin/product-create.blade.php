@extends('layouts.admin')

@section('title', 'Add product')

@section('content')
    <x-admin.page-header title="Add product" description="Fields marked * are required. Everything else is optional and only appears on the storefront when filled in."
        :breadcrumbs="['Catalogue' => route('product'), 'Products' => route('product'), 'Add product' => null]">
        <x-slot:actions>
            <a href="{{ route('product') }}" class="btn btn-ghost"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back to products</a>
        </x-slot:actions>
    </x-admin.page-header>

    <form action="{{ route('addItem') }}" method="POST" enctype="multipart/form-data" data-loading>
        @csrf
        @include('admin.partials.product-form', ['item' => null])

        <div class="form-actions">
            <span class="small muted"><span class="req">*</span> Required</span>
            <div class="right">
                <a href="{{ route('product') }}" class="btn btn-ghost">Cancel</a>
                <button type="reset" class="btn">Reset</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2" aria-hidden="true"></i> Save product</button>
            </div>
        </div>
    </form>
@endsection
