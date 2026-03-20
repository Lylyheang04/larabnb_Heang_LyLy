@extends('Layouts.main') 

@section('title')
    Home
@endsection

@section('content')
<div class="pb-25">
    <h3 class="font-bold text-3xl mb-2">Explore Stays</h3>
    <p class="text-gray-500 text-sm">
        Book unique places to stay and things to do.
    </p>

    <x-listing-card :properties="$properties"></x-listing-card>
</div>
@endsection
