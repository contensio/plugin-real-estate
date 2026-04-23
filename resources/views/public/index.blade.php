@php $t = 'contensio-real-estate::contensio-real-estate'; @endphp
@component('contensio-real-estate::public._layout', ['pageTitle' => $config['page_title']])
<h1 class="re-title">{{ $config['page_title'] }}</h1>
<p class="re-intro">{{ $config['page_intro'] }}</p>

<form method="GET" action="{{ route('contensio-real-estate.public.index') }}" class="re-filters">
    <div class="re-filters-row">
        <div>
            <label>{{ __($t . '.form.listing_type') }}</label>
            <select name="listing_type">
                <option value="">{{ __($t . '.public.any_listing_type') }}</option>
                <option value="sale" {{ $filters['listing_type'] === 'sale' ? 'selected' : '' }}>{{ __($t . '.listing_type.sale') }}</option>
                <option value="rent" {{ $filters['listing_type'] === 'rent' ? 'selected' : '' }}>{{ __($t . '.listing_type.rent') }}</option>
            </select>
        </div>
        <div>
            <label>{{ __($t . '.form.property_type') }}</label>
            <select name="property_type">
                <option value="">{{ __($t . '.public.any_type') }}</option>
                @foreach(['house','apartment','land','office','commercial','other'] as $pt)
                <option value="{{ $pt }}" {{ $filters['property_type'] === $pt ? 'selected' : '' }}>{{ __($t . '.property_type.' . $pt) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>{{ __($t . '.form.city') }}</label>
            <select name="city">
                <option value="">{{ __($t . '.public.any_city') }}</option>
                @foreach($cities as $c)
                <option value="{{ $c }}" {{ $filters['city'] === $c ? 'selected' : '' }}>{{ $c }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>{{ __($t . '.form.bedrooms') }}</label>
            <select name="bedrooms">
                <option value="">{{ __($t . '.public.any_bedrooms') }}</option>
                @foreach([1,2,3,4,5] as $n)
                <option value="{{ $n }}" {{ (int) $filters['bedrooms'] === $n ? 'selected' : '' }}>{{ __($t . '.public.bedrooms_plus', ['count' => $n]) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>{{ __($t . '.public.min_price') }}</label>
            <input type="number" name="min_price" value="{{ $filters['min_price'] }}" min="0" step="1000">
        </div>
        <div>
            <label>{{ __($t . '.public.max_price') }}</label>
            <input type="number" name="max_price" value="{{ $filters['max_price'] }}" min="0" step="1000">
        </div>
        <div>
            <label>{{ __($t . '.public.search') }}</label>
            <input type="search" name="search" value="{{ $filters['search'] }}" placeholder="...">
        </div>
        <div style="display:flex;gap:8px;">
            <button type="submit" class="re-btn">{{ __($t . '.public.apply') }}</button>
            <a href="{{ route('contensio-real-estate.public.index') }}" class="re-btn re-btn-secondary">{{ __($t . '.public.reset') }}</a>
        </div>
    </div>
</form>

<p style="color:#6b7280;font-size:14px;margin:0 0 16px 0;">
    {{ __($t . '.public.results', ['count' => $listings->total()]) }}
</p>

@if($listings->isEmpty())
<div class="re-card" style="padding:48px 24px;text-align:center;color:#6b7280;">
    <i class="bi bi-house-x" style="font-size:40px;display:block;margin-bottom:12px;"></i>
    {{ __($t . '.public.no_results') }}
</div>
@else
<div class="re-grid">
    @foreach($listings as $listing)
    <a href="{{ route('contensio-real-estate.public.show', $listing->slug) }}" class="re-listing">
        <div class="re-photo" @if($listing->primaryImage) style="background-image:url('{{ $listing->primaryImage->url }}')" @endif>
            @if(!$listing->primaryImage)
            <div style="display:flex;align-items:center;justify-content:center;height:100%;color:#9ca3af;font-size:32px;"><i class="bi bi-image"></i></div>
            @endif
            <span class="re-badge">{{ $listing->listingTypeLabel() }}</span>
        </div>
        <div class="re-body">
            <p class="re-price">{{ $listing->formattedPrice() ?? '-' }}</p>
            <h3 class="re-headline">{{ $listing->title }}</h3>
            <p class="re-loc"><i class="bi bi-geo-alt"></i> {{ $listing->city }}@if($listing->country), {{ $listing->country }}@endif</p>
            <div class="re-meta">
                @if($listing->bedrooms !== null)<span><i class="bi bi-door-closed"></i> {{ $listing->bedrooms }} {{ __($t . '.public.beds') }}</span>@endif
                @if($listing->bathrooms !== null)<span><i class="bi bi-droplet"></i> {{ $listing->bathrooms }} {{ __($t . '.public.baths') }}</span>@endif
                @if($listing->area !== null)<span><i class="bi bi-arrows-fullscreen"></i> {{ $listing->area }} {{ __($t . '.area_unit.' . $listing->area_unit) }}</span>@endif
            </div>
        </div>
    </a>
    @endforeach
</div>

<div style="margin-top:32px;">
    {{ $listings->links() }}
</div>
@endif
@endcomponent
