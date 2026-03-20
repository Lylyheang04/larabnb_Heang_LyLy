<?php

use App\Models\Property;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
       $properties = Property::all();
    
    return view('index', compact('properties'));
})->name('home');

Route::get('/properties/{id}', function($id) {
      $property = Property::findOrFail($id);
    return view('detail', compact("property"));
})->name('property.detail');