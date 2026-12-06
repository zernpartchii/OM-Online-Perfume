{{-- Session messages are handed to shop.js, which shows them as toasts. --}}
@foreach (['success' => 'success', 'info' => 'info', 'fail' => 'error'] as $key => $type)
    @if (session()->has($key))
        <span class="hidden" data-flash="{{ $type }}" data-message="{{ session($key) }}"></span>
    @endif
@endforeach
@if (session('status'))
    <span class="hidden" data-flash="success" data-message="{{ session('status') }}"></span>
@endif
