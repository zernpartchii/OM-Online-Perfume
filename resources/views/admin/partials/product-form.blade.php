{{--
    Product create / edit form body. $item is null when creating.
    Optional fields left empty are simply not shown on the storefront —
    enter only information you have verified for the product.
--}}
@php
    $v = fn ($field) => old($field, $item->{$field} ?? '');
    $err = fn ($field) => $errors->has($field) ? 'is-invalid' : '';
    $c = config('shop.currency');
@endphp

<div class="grid grid-main-side">
    <div class="stack">
        {{-- Basic information --}}
        <section class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Basic information</h2>
                    <p class="card-subtitle">What customers see first on the product card and page.</p>
                </div>
            </div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="field span-2">
                        <label for="p-item">Product name<span class="req" aria-hidden="true">*</span></label>
                        <input id="p-item" type="text" name="item" class="input {{ $err('item') }}" value="{{ $v('item') }}" maxlength="255" required placeholder="e.g. Black Rose" @error('item') aria-describedby="p-item-err" aria-invalid="true" @enderror>
                        @error('item')<span class="field-error" id="p-item-err">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="p-brand">Brand / house <span class="optional">(optional)</span></label>
                        <input id="p-brand" type="text" name="brand" class="input {{ $err('brand') }}" value="{{ $v('brand') }}" maxlength="100" list="brand-options" placeholder="e.g. Kasaruolan">
                        <datalist id="brand-options">
                            @foreach (\App\Models\Item::whereNotNull('brand')->where('brand', '!=', '')->distinct()->orderBy('brand')->pluck('brand') as $brand)
                                <option value="{{ $brand }}">
                            @endforeach
                        </datalist>
                        @error('brand')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="p-gender">Collection <span class="optional">(optional)</span></label>
                        <select id="p-gender" name="gender" class="select {{ $err('gender') }}">
                            <option value="">Not set</option>
                            @foreach (config('shop.genders') as $key => $label)
                                <option value="{{ $key }}" @selected($v('gender') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('gender')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field span-2">
                        <label for="p-description">Description<span class="req" aria-hidden="true">*</span></label>
                        <textarea id="p-description" name="description" class="textarea {{ $err('description') }}" rows="4" required placeholder="Describe the fragrance in your own words.">{{ $v('description') }}</textarea>
                        @error('description')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>
        </section>

        {{-- Fragrance profile --}}
        <section class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Fragrance profile</h2>
                    <p class="card-subtitle">Optional — only enter details supplied by the fragrance house.</p>
                </div>
            </div>
            <div class="card-body">
                <div class="form-grid cols-3">
                    <div class="field">
                        <label for="p-concentration">Concentration</label>
                        <select id="p-concentration" name="concentration" class="select {{ $err('concentration') }}">
                            <option value="">Not set</option>
                            @foreach (config('shop.concentrations') as $key => $label)
                                <option value="{{ $key }}" @selected($v('concentration') === $key)>{{ $label }} ({{ $key }})</option>
                            @endforeach
                        </select>
                        @error('concentration')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="p-size">Bottle size</label>
                        <div class="input-group">
                            <input id="p-size" type="number" name="size_ml" class="input {{ $err('size_ml') }}" value="{{ $v('size_ml') }}" min="1" max="5000" inputmode="numeric" placeholder="50">
                            <span class="addon">ml</span>
                        </div>
                        @error('size_ml')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="p-family">Fragrance family</label>
                        <input id="p-family" type="text" name="fragrance_family" class="input {{ $err('fragrance_family') }}" value="{{ $v('fragrance_family') }}" list="family-options" maxlength="50" placeholder="e.g. Floral">
                        <datalist id="family-options">
                            @foreach (config('shop.families') as $family)
                                <option value="{{ $family }}">
                            @endforeach
                        </datalist>
                        @error('fragrance_family')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="p-top">Top notes</label>
                        <input id="p-top" type="text" name="top_notes" class="input {{ $err('top_notes') }}" value="{{ $v('top_notes') }}" maxlength="1000" placeholder="Bergamot, Pink pepper">
                        @error('top_notes')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="p-heart">Heart notes</label>
                        <input id="p-heart" type="text" name="heart_notes" class="input {{ $err('heart_notes') }}" value="{{ $v('heart_notes') }}" maxlength="1000" placeholder="Rose, Jasmine">
                        @error('heart_notes')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="p-base">Base notes</label>
                        <input id="p-base" type="text" name="base_notes" class="input {{ $err('base_notes') }}" value="{{ $v('base_notes') }}" maxlength="1000" placeholder="Vanilla, Musk">
                        @error('base_notes')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <p class="field-help span-all" style="margin-top:-6px">Separate notes with commas.</p>
                    <div class="field">
                        <label for="p-character">Scent character</label>
                        <input id="p-character" type="text" name="scent_character" class="input {{ $err('scent_character') }}" value="{{ $v('scent_character') }}" maxlength="255" placeholder="Warm, Sweet">
                        @error('scent_character')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="p-occasion">Best occasion</label>
                        <input id="p-occasion" type="text" name="occasion" class="input {{ $err('occasion') }}" value="{{ $v('occasion') }}" maxlength="255" placeholder="Evening, Special events">
                        @error('occasion')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="p-season">Recommended season</label>
                        <input id="p-season" type="text" name="season" class="input {{ $err('season') }}" value="{{ $v('season') }}" maxlength="255" placeholder="Autumn, Winter">
                        @error('season')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>
        </section>

        {{-- Verified performance --}}
        <section class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Performance &amp; origin</h2>
                    <p class="card-subtitle">Leave blank unless the manufacturer states it — the storefront never guesses.</p>
                </div>
            </div>
            <div class="card-body">
                <div class="form-grid cols-3">
                    <div class="field">
                        <label for="p-longevity">Longevity</label>
                        <input id="p-longevity" type="text" name="longevity" class="input {{ $err('longevity') }}" value="{{ $v('longevity') }}" maxlength="255">
                        @error('longevity')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="p-sillage">Sillage</label>
                        <input id="p-sillage" type="text" name="sillage" class="input {{ $err('sillage') }}" value="{{ $v('sillage') }}" maxlength="255">
                        @error('sillage')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="p-origin">Origin / manufacturer</label>
                        <input id="p-origin" type="text" name="origin" class="input {{ $err('origin') }}" value="{{ $v('origin') }}" maxlength="255">
                        @error('origin')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="stack">
        {{-- Media --}}
        <section class="card">
            <div class="card-header"><h2 class="card-title">Images</h2></div>
            <div class="card-body">
                <div class="field">
                    <span class="label" id="p-image-label">Main image @if (!$item)<span class="req" aria-hidden="true">*</span>@endif</span>
                    <label class="upload {{ $item ? 'has-preview' : '' }} {{ $err('image') }}" data-upload>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp" aria-labelledby="p-image-label" @if (!$item) required @endif>
                        <img class="preview" @if ($item) src="{{ $item->image_url }}" @endif alt="Main image preview">
                        <span class="upload-empty">
                            <i class="bi bi-image" aria-hidden="true"></i>
                            <strong>Click or drop an image</strong>
                            <span>JPG, PNG, GIF or WebP · up to 4 MB</span>
                        </span>
                        <span class="upload-name"></span>
                    </label>
                    @if ($item)<span class="field-help">Choose a new file to replace the current image.</span>@endif
                    @error('image')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="field" style="margin-top:18px">
                    <label for="p-gallery">Gallery images <span class="optional">(up to 8)</span></label>
                    <input id="p-gallery" type="file" name="gallery[]" class="input {{ $err('gallery') }} {{ $err('gallery.*') }}" accept="image/jpeg,image/png,image/gif,image/webp" multiple data-gallery-input="#gallery-preview">
                    <div class="thumbs" id="gallery-preview" hidden style="margin-top:8px"></div>
                    @error('gallery')<span class="field-error">{{ $message }}</span>@enderror
                    @error('gallery.*')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                @if ($item && !empty($item->gallery))
                    <div class="field" style="margin-top:18px">
                        <span class="label">Current gallery <span class="optional">— tick to remove on save</span></span>
                        <div class="thumbs">
                            @foreach ($item->gallery as $i => $path)
                                <div class="thumb-tile">
                                    <img src="{{ \App\Models\Item::assetUrl($path) }}" alt="Gallery image {{ $i + 1 }}" loading="lazy">
                                    <label><input type="checkbox" name="remove_gallery[]" value="{{ $path }}"> Remove</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>

        {{-- Pricing & inventory --}}
        <section class="card">
            <div class="card-header"><h2 class="card-title">Pricing &amp; inventory</h2></div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="field">
                        <label for="p-price">Selling price<span class="req" aria-hidden="true">*</span></label>
                        <div class="input-group">
                            <span class="addon">{{ $c }}</span>
                            <input id="p-price" type="number" step="0.01" min="0" name="price" class="input {{ $err('price') }}" value="{{ $v('price') }}" required inputmode="decimal" placeholder="0.00">
                        </div>
                        @error('price')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="p-original">Compare-at price</label>
                        <div class="input-group">
                            <span class="addon">{{ $c }}</span>
                            <input id="p-original" type="number" step="0.01" min="0" name="original_price" class="input {{ $err('original_price') }}" value="{{ $v('original_price') }}" inputmode="decimal" placeholder="Optional">
                        </div>
                        @error('original_price')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <p class="field-help span-all" style="margin-top:-8px">Set a compare-at price higher than the selling price to show the product as on sale.</p>
                    <div class="field span-2">
                        <label for="p-qty">Quantity in stock<span class="req" aria-hidden="true">*</span></label>
                        <input id="p-qty" type="number" min="0" step="1" name="qty" class="input {{ $err('qty') }}" value="{{ $v('qty') }}" required inputmode="numeric" placeholder="0">
                        <span class="field-help">At {{ \App\Models\Item::LOW_STOCK }} or fewer the product is flagged as low stock; at 0 customers can't add it to their bag.</span>
                        @error('qty')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>
        </section>

        {{-- Visibility --}}
        <section class="card">
            <div class="card-header"><h2 class="card-title">Storefront visibility</h2></div>
            <div class="card-body" style="display:grid;gap:10px">
                <label class="check">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $item->is_featured ?? false))>
                    <span><strong>Featured</strong><span>Shown in “Featured fragrances” on the homepage.</span></span>
                </label>
                <label class="check">
                    <input type="checkbox" name="is_exclusive" value="1" @checked(old('is_exclusive', $item->is_exclusive ?? false))>
                    <span><strong>Exclusive collection</strong><span>Shown in the exclusive / luxury section.</span></span>
                </label>
            </div>
        </section>
    </div>
</div>
