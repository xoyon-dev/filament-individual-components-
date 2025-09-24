<?php

use App\Livewire\CreateCategory;
use Illuminate\Support\Facades\Route;

Route::get('categories/create', CreateCategory::class);

Route::get('/', function () {
    return view('welcome');
});
