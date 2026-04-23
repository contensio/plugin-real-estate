@extends('contensio::admin.layout')

@section('title', __('contensio-real-estate::contensio-real-estate.admin.new_listing'))

@section('content')
<div class="p-6 max-w-5xl">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">{{ __('contensio-real-estate::contensio-real-estate.admin.new_listing') }}</h1>

    @include('contensio-real-estate::admin.listings._form', [
        'action' => route('contensio-real-estate.store'),
        'method' => 'POST',
    ])
</div>
@endsection
