<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CropController;

Route::get('/', function () {
    return redirect()->route('crops.index');
});

Route::resource('crops', CropController::class);
