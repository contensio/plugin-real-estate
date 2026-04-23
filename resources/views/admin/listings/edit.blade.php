@extends('contensio::admin.layout')

@section('title', $listing->title)

@section('content')
<div class="p-6 max-w-5xl">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $listing->title }}</h1>
            <div class="mt-1">
                <span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-full {{ $listing->statusBadgeClass() }}">
                    {{ $listing->statusLabel() }}
                </span>
            </div>
        </div>
        @if($listing->status === \Contensio\RealEstate\Models\Listing::STATUS_ACTIVE)
        <a href="{{ route('contensio-real-estate.public.show', $listing->slug) }}" target="_blank"
           class="inline-flex items-center gap-2 border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg">
            <i class="bi bi-box-arrow-up-right"></i> View public page
        </a>
        @endif
    </div>

    @if(session('success'))
    <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-green-800 text-sm">{{ session('success') }}</div>
    @endif

    @include('contensio-real-estate::admin.listings._form', [
        'action' => route('contensio-real-estate.update', $listing->id),
        'method' => 'PUT',
    ])
</div>
@endsection
