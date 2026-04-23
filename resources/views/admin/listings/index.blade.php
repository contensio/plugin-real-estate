@extends('contensio::admin.layout')

@section('title', __('contensio-real-estate::contensio-real-estate.admin.title'))

@section('content')
@php $t = 'contensio-real-estate::contensio-real-estate'; @endphp
<div class="p-6">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ __($t . '.admin.title') }}</h1>
            <p class="mt-1 text-gray-500">{{ __($t . '.admin.subtitle') }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('contensio-real-estate.settings') }}"
               class="inline-flex items-center gap-2 border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                <i class="bi bi-gear"></i>
                Settings
            </a>
            <a href="{{ url('/real-estate') }}" target="_blank"
               class="inline-flex items-center gap-2 border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                <i class="bi bi-box-arrow-up-right"></i>
                View public page
            </a>
            <a href="{{ route('contensio-real-estate.create') }}"
               class="inline-flex items-center gap-2 bg-ember-500 hover:bg-ember-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
                <i class="bi bi-plus-lg"></i>
                {{ __($t . '.admin.new_listing') }}
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-green-800 text-sm">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-2 md:grid-cols-6 gap-3 mb-6">
        @foreach([
            ['key' => 'all',      'label' => 'All',      'color' => 'text-gray-900'],
            ['key' => 'active',   'label' => __($t . '.status.active'),   'color' => 'text-green-700'],
            ['key' => 'draft',    'label' => __($t . '.status.draft'),    'color' => 'text-gray-700'],
            ['key' => 'sold',     'label' => __($t . '.status.sold'),     'color' => 'text-blue-700'],
            ['key' => 'rented',   'label' => __($t . '.status.rented'),   'color' => 'text-purple-700'],
            ['key' => 'inactive', 'label' => __($t . '.status.inactive'), 'color' => 'text-red-700'],
        ] as $stat)
        <a href="{{ route('contensio-real-estate.index', ['status' => $stat['key']]) }}"
           class="bg-white border {{ $status === $stat['key'] ? 'border-ember-400 ring-1 ring-ember-400' : 'border-gray-200' }} rounded-xl p-4 hover:border-ember-300 transition-colors">
            <p class="text-xs text-gray-500 font-medium">{{ $stat['label'] }}</p>
            <p class="mt-1 text-xl font-bold {{ $stat['color'] }}">{{ number_format($counts[$stat['key']]) }}</p>
        </a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('contensio-real-estate.index') }}" class="flex gap-3 mb-4">
        <input type="hidden" name="status" value="{{ $status }}">
        <input type="text" name="search" value="{{ $search }}" placeholder="{{ __($t . '.admin.search') }}"
               class="flex-1 max-w-md border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400">
        <button class="border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg">Search</button>
    </form>

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        @if($listings->isEmpty())
        <div class="py-16 text-center text-gray-400">
            <i class="bi bi-house text-4xl mb-3 block"></i>
            <p class="text-lg font-medium">{{ __($t . '.admin.empty') }}</p>
            <p class="text-sm mt-1">{{ __($t . '.admin.empty_hint') }}</p>
        </div>
        @else
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 bg-gray-50">
                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wider text-gray-500">{{ __($t . '.admin.col_listing') }}</th>
                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wider text-gray-500">{{ __($t . '.admin.col_price') }}</th>
                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wider text-gray-500">{{ __($t . '.admin.col_location') }}</th>
                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wider text-gray-500">{{ __($t . '.admin.col_status') }}</th>
                    <th class="text-right px-5 py-3 text-xs font-bold uppercase tracking-wider text-gray-500">{{ __($t . '.admin.col_views') }}</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($listings as $listing)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-3">
                            @if($listing->primaryImage)
                            <img src="{{ $listing->primaryImage->url }}" alt="" class="w-14 h-10 rounded object-cover border border-gray-200">
                            @else
                            <div class="w-14 h-10 rounded bg-gray-100 flex items-center justify-center text-gray-400">
                                <i class="bi bi-image"></i>
                            </div>
                            @endif
                            <div>
                                <div class="font-medium text-gray-900">{{ $listing->title }}</div>
                                <div class="text-xs text-gray-500">
                                    {{ $listing->listingTypeLabel() }} &middot; {{ $listing->propertyTypeLabel() }}
                                    @if($listing->is_featured) <span class="text-ember-600">&middot; Featured</span>@endif
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3.5 text-gray-700 whitespace-nowrap">{{ $listing->formattedPrice() ?? '-' }}</td>
                    <td class="px-5 py-3.5 text-gray-600 text-xs">{{ $listing->city }}@if($listing->country), {{ $listing->country }}@endif</td>
                    <td class="px-5 py-3.5">
                        <span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-full {{ $listing->statusBadgeClass() }}">
                            {{ $listing->statusLabel() }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-right text-gray-500 text-xs">{{ number_format($listing->views_count) }}</td>
                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                        <a href="{{ route('contensio-real-estate.edit', $listing->id) }}"
                           class="text-gray-500 hover:text-ember-600 mr-3"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('contensio-real-estate.destroy', $listing->id) }}"
                              onsubmit="return confirm('{{ __($t . '.confirm.delete_listing') }}')" class="inline">
                            @csrf @method('DELETE')
                            <button class="text-gray-400 hover:text-red-600"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($listings->hasPages())
        <div class="px-5 py-4 border-t border-gray-100">{{ $listings->links() }}</div>
        @endif
        @endif
    </div>

</div>
@endsection
