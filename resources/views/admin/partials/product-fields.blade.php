{{--
    Optional fragrance details for a product (admin). Leave a field empty and
    the storefront simply does not show it — enter only verified information.
    $item: Item|null
--}}
@php $v = fn ($field) => old($field, $item->{$field} ?? ''); @endphp
<div class="row g-2">
    <div class="col-md-4">
        <label class="form-label small fw-semibold mb-1">Brand / house</label>
        <input type="text" name="brand" class="form-control" value="{{ $v('brand') }}" maxlength="100">
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold mb-1">Collection</label>
        <select name="gender" class="form-select">
            <option value="">—</option>
            @foreach (config('shop.genders') as $key => $label)
                <option value="{{ $key }}" @selected($v('gender') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold mb-1">Concentration</label>
        <select name="concentration" class="form-select">
            <option value="">—</option>
            @foreach (config('shop.concentrations') as $key => $label)
                <option value="{{ $key }}" @selected($v('concentration') === $key)>{{ $label }} ({{ $key }})</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label small fw-semibold mb-1">Bottle size (ml)</label>
        <input type="number" name="size_ml" class="form-control" value="{{ $v('size_ml') }}" min="1">
    </div>
    <div class="col-md-3">
        <label class="form-label small fw-semibold mb-1">Original price (if discounted)</label>
        <input type="number" step="0.01" name="original_price" class="form-control" value="{{ $v('original_price') }}" min="0">
    </div>
    <div class="col-md-3">
        <label class="form-label small fw-semibold mb-1">Fragrance family</label>
        <input type="text" name="fragrance_family" class="form-control" value="{{ $v('fragrance_family') }}" list="family-options" maxlength="50">
        <datalist id="family-options">
            @foreach (config('shop.families') as $family)
                <option value="{{ $family }}">
            @endforeach
        </datalist>
    </div>
    <div class="col-md-3">
        <label class="form-label small fw-semibold mb-1">Origin / manufacturer</label>
        <input type="text" name="origin" class="form-control" value="{{ $v('origin') }}" maxlength="255">
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold mb-1">Top notes <span class="text-muted fw-normal">(comma-separated)</span></label>
        <input type="text" name="top_notes" class="form-control" value="{{ $v('top_notes') }}" placeholder="e.g. Bergamot, Pink pepper">
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold mb-1">Heart notes</label>
        <input type="text" name="heart_notes" class="form-control" value="{{ $v('heart_notes') }}" placeholder="e.g. Rose, Jasmine">
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold mb-1">Base notes</label>
        <input type="text" name="base_notes" class="form-control" value="{{ $v('base_notes') }}" placeholder="e.g. Vanilla, Musk">
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold mb-1">Scent character</label>
        <input type="text" name="scent_character" class="form-control" value="{{ $v('scent_character') }}" placeholder="e.g. Warm, Sweet">
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold mb-1">Longevity <span class="text-muted fw-normal">(verified only)</span></label>
        <input type="text" name="longevity" class="form-control" value="{{ $v('longevity') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold mb-1">Sillage <span class="text-muted fw-normal">(verified only)</span></label>
        <input type="text" name="sillage" class="form-control" value="{{ $v('sillage') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold mb-1">Best occasion</label>
        <input type="text" name="occasion" class="form-control" value="{{ $v('occasion') }}" placeholder="e.g. Evening, Special events">
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold mb-1">Recommended season</label>
        <input type="text" name="season" class="form-control" value="{{ $v('season') }}" placeholder="e.g. Autumn, Winter">
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold mb-1">Gallery images <span class="text-muted fw-normal">(optional, up to 8)</span></label>
        <input type="file" name="gallery[]" class="form-control" accept="image/*" multiple>
    </div>
    <div class="col-md-6 d-flex align-items-end gap-4 pb-2">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured_{{ $item->id ?? 'new' }}" @checked(old('is_featured', $item->is_featured ?? false))>
            <label class="form-check-label" for="is_featured_{{ $item->id ?? 'new' }}">Featured on homepage</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_exclusive" value="1" id="is_exclusive_{{ $item->id ?? 'new' }}" @checked(old('is_exclusive', $item->is_exclusive ?? false))>
            <label class="form-check-label" for="is_exclusive_{{ $item->id ?? 'new' }}">Exclusive / luxury collection</label>
        </div>
    </div>
</div>
