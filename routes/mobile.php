<?php

use App\NativeComponents\DiseaseDetails;
use App\NativeComponents\Home;
use App\NativeComponents\SearchDiseases;
use Illuminate\Support\Facades\Route;

Route::native('/', Home::class);
Route::native('/search-diseases', SearchDiseases::class);
Route::native('/disease-details', DiseaseDetails::class);
