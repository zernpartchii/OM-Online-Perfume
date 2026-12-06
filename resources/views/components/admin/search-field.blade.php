@props(['value' => null, 'placeholder' => 'Search…', 'label' => 'Search', 'id' => 'table-search'])
<div class="search">
    <i class="bi bi-search" aria-hidden="true"></i>
    <label for="{{ $id }}" class="sr-only">{{ $label }}</label>
    <input id="{{ $id }}" type="search" name="q" value="{{ $value }}" class="input" placeholder="{{ $placeholder }}" maxlength="100" autocomplete="off">
</div>
