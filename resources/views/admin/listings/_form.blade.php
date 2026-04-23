@php
    $t = 'contensio-real-estate::contensio-real-estate';
    $selectedAmenities = old('amenities', $listing->amenities ?? []);
    if (!is_array($selectedAmenities)) $selectedAmenities = [];
@endphp

@if($errors->any())
<div class="mb-6 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-red-800 text-sm">
    <ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

<form method="POST" action="{{ $action }}" class="space-y-6">
    @csrf
    @if($method === 'PUT') @method('PUT') @endif

    {{-- Basics --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __($t . '.form.basics_section') }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.form.title') }}</label>
                <input type="text" name="title" value="{{ old('title', $listing->title) }}" required maxlength="200"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.form.listing_type') }}</label>
                <select name="listing_type" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    @foreach(['sale', 'rent'] as $lt)
                    <option value="{{ $lt }}" {{ old('listing_type', $listing->listing_type) === $lt ? 'selected' : '' }}>
                        {{ __($t . '.listing_type.' . $lt) }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.form.property_type') }}</label>
                <select name="property_type" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    @foreach(['house','apartment','land','office','commercial','other'] as $pt)
                    <option value="{{ $pt }}" {{ old('property_type', $listing->property_type) === $pt ? 'selected' : '' }}>
                        {{ __($t . '.property_type.' . $pt) }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.form.description') }}</label>
                <textarea name="description" rows="5" maxlength="20000"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400">{{ old('description', $listing->description) }}</textarea>
            </div>
        </div>
    </div>

    {{-- Pricing --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __($t . '.form.pricing_section') }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.form.price') }}</label>
                <input type="number" name="price" value="{{ old('price', $listing->price) }}" step="0.01" min="0"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.form.currency') }}</label>
                <input type="text" name="currency" value="{{ old('currency', $listing->currency) }}" required minlength="3" maxlength="3"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm uppercase">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.form.price_period') }}</label>
                <select name="price_period" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    @foreach(['total','month','week','day'] as $p)
                    <option value="{{ $p }}" {{ old('price_period', $listing->price_period) === $p ? 'selected' : '' }}>
                        {{ __($t . '.period.' . $p) }}
                    </option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-1">{{ __($t . '.form.price_period_hint') }}</p>
            </div>
        </div>
    </div>

    {{-- Property details --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __($t . '.form.details_section') }}</h2>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.form.bedrooms') }}</label>
                <input type="number" name="bedrooms" value="{{ old('bedrooms', $listing->bedrooms) }}" min="0" max="100"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.form.bathrooms') }}</label>
                <input type="number" name="bathrooms" value="{{ old('bathrooms', $listing->bathrooms) }}" min="0" max="100"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.form.area') }}</label>
                <input type="number" name="area" value="{{ old('area', $listing->area) }}" min="0"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.form.area_unit') }}</label>
                <select name="area_unit" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    @foreach(['sqm','sqft'] as $u)
                    <option value="{{ $u }}" {{ old('area_unit', $listing->area_unit) === $u ? 'selected' : '' }}>{{ __($t . '.area_unit.' . $u) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.form.year_built') }}</label>
                <input type="number" name="year_built" value="{{ old('year_built', $listing->year_built) }}" min="1800" max="{{ date('Y')+5 }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
        </div>
    </div>

    {{-- Location --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __($t . '.form.location_section') }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.form.address') }}</label>
                <input type="text" name="address" value="{{ old('address', $listing->address) }}" maxlength="255"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.form.city') }}</label>
                <input type="text" name="city" value="{{ old('city', $listing->city) }}" maxlength="120"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.form.region') }}</label>
                <input type="text" name="region" value="{{ old('region', $listing->region) }}" maxlength="120"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.form.country') }}</label>
                <input type="text" name="country" value="{{ old('country', $listing->country) }}" maxlength="120"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.form.postal_code') }}</label>
                <input type="text" name="postal_code" value="{{ old('postal_code', $listing->postal_code) }}" maxlength="20"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.form.latitude') }}</label>
                <input type="number" name="latitude" value="{{ old('latitude', $listing->latitude) }}" step="0.0000001" min="-90" max="90"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.form.longitude') }}</label>
                <input type="number" name="longitude" value="{{ old('longitude', $listing->longitude) }}" step="0.0000001" min="-180" max="180"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div class="md:col-span-2">
                <p class="text-xs text-gray-500">{{ __($t . '.form.coords_hint') }}</p>
            </div>
        </div>
    </div>

    {{-- Amenities --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __($t . '.form.amenities_section') }}</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
            @foreach(\Contensio\RealEstate\Models\Listing::amenitiesOptions() as $a)
            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="amenities[]" value="{{ $a }}" {{ in_array($a, $selectedAmenities, true) ? 'checked' : '' }}
                       class="rounded border-gray-300 text-ember-500 focus:ring-ember-400">
                {{ __($t . '.amenities.' . $a) }}
            </label>
            @endforeach
        </div>
    </div>

    {{-- Images --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6" x-data="{ rows: [0] }">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __($t . '.form.images_section') }}</h2>

        @if($listing->exists && $listing->images->count())
        <p class="text-sm font-medium text-gray-700 mb-2">{{ __($t . '.form.existing') }}</p>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-5">
            @foreach($listing->images as $img)
            <div class="relative group">
                <img src="{{ $img->url }}" alt="" class="w-full aspect-[4/3] object-cover rounded-lg border border-gray-200">
                @if($img->caption)
                <p class="text-xs text-gray-500 mt-1 truncate">{{ $img->caption }}</p>
                @endif
                <form method="POST" action="{{ route('contensio-real-estate.images.destroy', [$listing->id, $img->id]) }}"
                      onsubmit="return confirm('{{ __($t . '.confirm.delete_image') }}')"
                      class="absolute top-1 right-1 opacity-0 group-hover:opacity-100 transition-opacity">
                    @csrf @method('DELETE')
                    <button class="bg-red-600 text-white text-xs rounded px-2 py-1"><i class="bi bi-trash"></i></button>
                </form>
            </div>
            @endforeach
        </div>
        @endif

        <div id="cb-image-rows" class="space-y-2">
            <div class="flex gap-2">
                <input type="url" name="image_urls[]" placeholder="https://..."
                       class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400">
                <input type="text" name="image_captions[]" placeholder="{{ __($t . '.form.image_caption') }}" maxlength="255"
                       class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400">
            </div>
        </div>

        <button type="button" id="cb-add-image-row"
                class="mt-3 inline-flex items-center gap-2 text-sm text-ember-600 hover:text-ember-700 font-medium">
            <i class="bi bi-plus-lg"></i> {{ __($t . '.form.add_image_row') }}
        </button>

        <script>
        document.getElementById('cb-add-image-row').addEventListener('click', function () {
            var rows = document.getElementById('cb-image-rows');
            var wrap = document.createElement('div');
            wrap.className = 'flex gap-2';
            wrap.innerHTML = '<input type="url" name="image_urls[]" placeholder="https://..." class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400">'
                           + '<input type="text" name="image_captions[]" placeholder="{{ __($t . '.form.image_caption') }}" maxlength="255" class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400">';
            rows.appendChild(wrap);
        });
        </script>
    </div>

    {{-- Agent contact --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-1">{{ __($t . '.form.agent_section') }}</h2>
        <p class="text-sm text-gray-500 mb-4">{{ __($t . '.form.agent_hint') }}</p>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.form.agent_name') }}</label>
                <input type="text" name="agent_name" value="{{ old('agent_name', $listing->agent_name) }}" maxlength="150"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.form.agent_email') }}</label>
                <input type="email" name="agent_email" value="{{ old('agent_email', $listing->agent_email) }}" maxlength="200"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.form.agent_phone') }}</label>
                <input type="tel" name="agent_phone" value="{{ old('agent_phone', $listing->agent_phone) }}" maxlength="50"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
        </div>
    </div>

    {{-- Status --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __($t . '.form.status_section') }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.form.status') }}</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    @foreach(['draft','active','sold','rented','inactive'] as $s)
                    <option value="{{ $s }}" {{ old('status', $listing->status) === $s ? 'selected' : '' }}>{{ __($t . '.status.' . $s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <label class="flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $listing->is_featured) ? 'checked' : '' }}
                           class="rounded border-gray-300 text-ember-500 focus:ring-ember-400">
                    {{ __($t . '.form.is_featured') }}
                </label>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-between pt-2">
        <a href="{{ route('contensio-real-estate.index') }}" class="text-sm text-gray-500 hover:text-gray-700">
            <i class="bi bi-arrow-left"></i> {{ __($t . '.form.back') }}
        </a>
        <button type="submit"
                class="bg-ember-500 hover:bg-ember-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
            {{ __($t . '.form.save') }}
        </button>
    </div>
</form>
