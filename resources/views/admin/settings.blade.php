@extends('contensio::admin.layout')

@section('title', __('contensio-real-estate::contensio-real-estate.settings.title'))

@section('content')
@php $t = 'contensio-real-estate::contensio-real-estate'; @endphp
<div class="p-6 max-w-3xl">

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ __($t . '.settings.title') }}</h1>
            <p class="mt-1 text-gray-500">{{ __($t . '.settings.subtitle') }}</p>
        </div>
        <a href="{{ route('contensio-real-estate.index') }}" class="text-sm text-gray-500 hover:text-gray-700">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    @if(session('success'))
    <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-green-800 text-sm">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('contensio-real-estate.settings.save') }}" class="space-y-6">
        @csrf

        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __($t . '.settings.page_section') }}</h2>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.settings.page_title') }}</label>
                    <input type="text" name="page_title" value="{{ $config['page_title'] }}" required maxlength="150"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.settings.page_intro') }}</label>
                    <textarea name="page_intro" rows="2" maxlength="500"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400">{{ $config['page_intro'] }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.settings.per_page') }}</label>
                    <input type="number" name="per_page" value="{{ $config['per_page'] }}" required min="3" max="60"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400">
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __($t . '.settings.defaults_section') }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.settings.default_currency') }}</label>
                    <input type="text" name="default_currency" value="{{ $config['default_currency'] }}" required minlength="3" maxlength="3"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm uppercase">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.settings.default_area_unit') }}</label>
                    <select name="default_area_unit" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                        @foreach(['sqm','sqft'] as $u)
                        <option value="{{ $u }}" {{ $config['default_area_unit'] === $u ? 'selected' : '' }}>{{ __($t . '.area_unit.' . $u) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __($t . '.settings.email_section') }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.settings.admin_email') }}</label>
                    <input type="email" name="admin_email" value="{{ $config['admin_email'] }}" maxlength="200"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    <p class="text-xs text-gray-500 mt-1">{{ __($t . '.settings.admin_email_hint') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.settings.from_name') }}</label>
                    <input type="text" name="from_name" value="{{ $config['from_name'] }}" maxlength="150"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __($t . '.settings.from_email') }}</label>
                    <input type="email" name="from_email" value="{{ $config['from_email'] }}" maxlength="200"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __($t . '.settings.map_section') }}</h2>
            <label class="flex items-start gap-3">
                <input type="checkbox" name="show_map" value="1" {{ $config['show_map'] ? 'checked' : '' }}
                       class="mt-0.5 rounded border-gray-300 text-ember-500 focus:ring-ember-400">
                <span>
                    <span class="block text-sm font-medium text-gray-700">{{ __($t . '.settings.show_map') }}</span>
                    <span class="block text-xs text-gray-500">{{ __($t . '.settings.show_map_hint') }}</span>
                </span>
            </label>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                    class="bg-ember-500 hover:bg-ember-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
                {{ __($t . '.settings.save') }}
            </button>
        </div>
    </form>

</div>
@endsection
