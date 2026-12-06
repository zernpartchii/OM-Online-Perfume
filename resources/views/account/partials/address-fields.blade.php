@php
    $val = fn ($field, $fallback = '') => $useOld ? old($field, $address->{$field} ?? $fallback) : ($address->{$field} ?? $fallback);
    $err = fn ($field) => $useOld && $errors->has($field) ? $errors->first($field) : null;
@endphp
<div class="form-grid">
    <div class="field">
        <label for="{{ $prefix }}-label">Label <span class="optional">(e.g. Home, Office)</span></label>
        <input id="{{ $prefix }}-label" class="input" name="label" value="{{ $val('label') }}" maxlength="50">
    </div>
    <div class="field">
        <label for="{{ $prefix }}-recipient">Recipient name</label>
        <input id="{{ $prefix }}-recipient" class="input {{ $err('recipient_name') ? 'is-invalid' : '' }}" name="recipient_name" value="{{ $val('recipient_name', $address ? '' : auth()->user()->name) }}" required>
        @if ($err('recipient_name'))<span class="field-error">{{ $err('recipient_name') }}</span>@endif
    </div>
    <div class="field">
        <label for="{{ $prefix }}-phone">Contact number</label>
        <input id="{{ $prefix }}-phone" class="input {{ $err('phone') ? 'is-invalid' : '' }}" type="tel" name="phone" value="{{ $val('phone') }}" required>
        @if ($err('phone'))<span class="field-error">{{ $err('phone') }}</span>@endif
    </div>
    <div class="field">
        <label for="{{ $prefix }}-line">Street address</label>
        <input id="{{ $prefix }}-line" class="input {{ $err('address_line') ? 'is-invalid' : '' }}" name="address_line" value="{{ $val('address_line') }}" placeholder="House no., street, barangay" required>
        @if ($err('address_line'))<span class="field-error">{{ $err('address_line') }}</span>@endif
    </div>
    <div class="field">
        <label for="{{ $prefix }}-city">City / Municipality</label>
        <input id="{{ $prefix }}-city" class="input {{ $err('city') ? 'is-invalid' : '' }}" name="city" value="{{ $val('city') }}" required>
        @if ($err('city'))<span class="field-error">{{ $err('city') }}</span>@endif
    </div>
    <div class="field">
        <label for="{{ $prefix }}-province">Province</label>
        <input id="{{ $prefix }}-province" class="input {{ $err('province') ? 'is-invalid' : '' }}" name="province" value="{{ $val('province') }}" required>
        @if ($err('province'))<span class="field-error">{{ $err('province') }}</span>@endif
    </div>
    <div class="field">
        <label for="{{ $prefix }}-postal">Postal code</label>
        <input id="{{ $prefix }}-postal" class="input {{ $err('postal_code') ? 'is-invalid' : '' }}" name="postal_code" value="{{ $val('postal_code') }}" inputmode="numeric" required>
        @if ($err('postal_code'))<span class="field-error">{{ $err('postal_code') }}</span>@endif
    </div>
</div>
