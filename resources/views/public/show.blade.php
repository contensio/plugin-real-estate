@php $t = 'contensio-real-estate::contensio-real-estate'; @endphp
@component('contensio-real-estate::public._layout', ['pageTitle' => $listing->title])
@push('head')
@if($config['show_map'] && $listing->hasCoordinates())
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
@endif
@endpush

<p style="margin:0 0 8px 0;">
    <a href="{{ route('contensio-real-estate.public.index') }}" style="color:#6b7280;text-decoration:none;font-size:14px;">
        <i class="bi bi-arrow-left"></i> {{ __($t . '.public.back_to_list') }}
    </a>
</p>

@if(session('success'))
<div class="re-alert re-alert-success">{{ session('success') }}</div>
@endif
@if($errors->any())
<div class="re-alert re-alert-error">
    <ul style="margin:0;padding-left:20px;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

<div style="display:grid;grid-template-columns:1fr;gap:24px;">
    <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap;">
        <div>
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
                <span style="background:#f97316;color:#ffffff;font-size:12px;font-weight:600;padding:4px 10px;border-radius:4px;">{{ $listing->listingTypeLabel() }}</span>
                <span style="background:#f3f4f6;color:#374151;font-size:12px;font-weight:600;padding:4px 10px;border-radius:4px;">{{ $listing->propertyTypeLabel() }}</span>
            </div>
            <h1 class="re-title" style="margin-bottom:4px;">{{ $listing->title }}</h1>
            <p class="re-loc" style="margin:0;"><i class="bi bi-geo-alt"></i> {{ $listing->locationLine() }}</p>
        </div>
        <div style="text-align:right;">
            <p style="font-size:28px;font-weight:700;margin:0;color:#111827;">{{ $listing->formattedPrice() }}</p>
            <p style="margin:0;color:#9ca3af;font-size:12px;">{{ __($t . '.public.views', ['count' => $listing->views_count]) }}</p>
        </div>
    </div>

    {{-- Gallery --}}
    @if($listing->images->count())
    <div class="re-card" style="padding:16px;">
        <div style="display:grid;grid-template-columns: 2fr 1fr 1fr;gap:8px;grid-auto-rows:180px;">
            @foreach($listing->images->take(5) as $i => $img)
            <div style="{{ $i === 0 ? 'grid-row: span 2; grid-column: span 1;' : '' }} background-image:url('{{ $img->url }}');background-size:cover;background-position:center;border-radius:8px;"></div>
            @endforeach
        </div>
    </div>
    @endif

    <div style="display:grid;grid-template-columns:1fr;gap:24px;">
        <div style="display:grid;grid-template-columns:1fr;gap:24px;">
            @media(min-width:768px){}

            {{-- Details --}}
            <div class="re-card" style="padding:24px;">
                <h2 style="margin:0 0 12px 0;font-size:18px;">{{ __($t . '.public.details') }}</h2>
                <dl style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:12px;margin:0;">
                    @if($listing->bedrooms !== null)
                    <div><dt style="color:#9ca3af;font-size:12px;">{{ __($t . '.form.bedrooms') }}</dt><dd style="margin:0;font-weight:600;">{{ $listing->bedrooms }}</dd></div>
                    @endif
                    @if($listing->bathrooms !== null)
                    <div><dt style="color:#9ca3af;font-size:12px;">{{ __($t . '.form.bathrooms') }}</dt><dd style="margin:0;font-weight:600;">{{ $listing->bathrooms }}</dd></div>
                    @endif
                    @if($listing->area !== null)
                    <div><dt style="color:#9ca3af;font-size:12px;">{{ __($t . '.form.area') }}</dt><dd style="margin:0;font-weight:600;">{{ $listing->area }} {{ __($t . '.area_unit.' . $listing->area_unit) }}</dd></div>
                    @endif
                    @if($listing->year_built)
                    <div><dt style="color:#9ca3af;font-size:12px;">{{ __($t . '.form.year_built') }}</dt><dd style="margin:0;font-weight:600;">{{ $listing->year_built }}</dd></div>
                    @endif
                </dl>

                @if($listing->description)
                <div style="margin-top:20px;color:#374151;line-height:1.7;white-space:pre-wrap;">{{ $listing->description }}</div>
                @endif
            </div>

            {{-- Amenities --}}
            @if(!empty($listing->amenities))
            <div class="re-card" style="padding:24px;">
                <h2 style="margin:0 0 12px 0;font-size:18px;">{{ __($t . '.public.amenities') }}</h2>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:8px;">
                    @foreach($listing->amenities as $a)
                    <div style="display:flex;align-items:center;gap:8px;color:#374151;font-size:14px;">
                        <i class="bi bi-check-circle" style="color:#16a34a;"></i>
                        {{ __($t . '.amenities.' . $a, [], $a) }}
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Map --}}
            @if($config['show_map'] && $listing->hasCoordinates())
            <div class="re-card" style="padding:24px;">
                <h2 style="margin:0 0 12px 0;font-size:18px;">{{ __($t . '.public.location') }}</h2>
                <div id="re-map" style="height:320px;border-radius:8px;"></div>
                <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
                <script>
                (function() {
                    var map = L.map('re-map').setView([{{ $listing->latitude }}, {{ $listing->longitude }}], 15);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                        maxZoom: 19,
                    }).addTo(map);
                    L.marker([{{ $listing->latitude }}, {{ $listing->longitude }}]).addTo(map)
                        .bindPopup(@json($listing->title)).openPopup();
                })();
                </script>
            </div>
            @endif

            {{-- Contact agent --}}
            <div class="re-card" style="padding:24px;">
                <h2 style="margin:0 0 12px 0;font-size:18px;">{{ __($t . '.public.contact_agent') }}</h2>
                @if($listing->agent_name || $listing->agent_phone)
                <div style="margin-bottom:16px;color:#374151;font-size:14px;">
                    @if($listing->agent_name)<div><strong>{{ $listing->agent_name }}</strong></div>@endif
                    @if($listing->agent_phone)<div><i class="bi bi-telephone"></i> {{ $listing->agent_phone }}</div>@endif
                </div>
                @endif

                <form method="POST" action="{{ route('contensio-real-estate.public.inquiry', $listing->slug) }}" style="display:grid;gap:12px;">
                    @csrf
                    <div>
                        <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:4px;">{{ __($t . '.public.your_name') }}</label>
                        <input type="text" name="name" value="{{ old('name') }}" required maxlength="150"
                               style="width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;">
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:4px;">{{ __($t . '.public.your_email') }}</label>
                            <input type="email" name="email" value="{{ old('email') }}" required maxlength="200"
                                   style="width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;">
                        </div>
                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:4px;">{{ __($t . '.public.your_phone') }}</label>
                            <input type="tel" name="phone" value="{{ old('phone') }}" maxlength="50"
                                   style="width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;">
                        </div>
                    </div>
                    <div>
                        <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:4px;">{{ __($t . '.public.your_message') }}</label>
                        <textarea name="message" rows="4" required maxlength="5000"
                                  style="width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;">{{ old('message', __($t . '.public.default_message')) }}</textarea>
                    </div>
                    <button type="submit" class="re-btn" style="justify-self:flex-start;">
                        <i class="bi bi-send"></i> {{ __($t . '.public.send_inquiry') }}
                    </button>
                </form>
            </div>
        </div>

    </div>

    @if($related->count())
    <div>
        <h2 style="margin:16px 0 12px 0;font-size:20px;">{{ __($t . '.public.related') }}</h2>
        <div class="re-grid">
            @foreach($related as $r)
            <a href="{{ route('contensio-real-estate.public.show', $r->slug) }}" class="re-listing">
                <div class="re-photo" @if($r->primaryImage) style="background-image:url('{{ $r->primaryImage->url }}')" @endif></div>
                <div class="re-body">
                    <p class="re-price">{{ $r->formattedPrice() ?? '-' }}</p>
                    <h3 class="re-headline">{{ $r->title }}</h3>
                    <p class="re-loc"><i class="bi bi-geo-alt"></i> {{ $r->city }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endcomponent
