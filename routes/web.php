<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;

Route::get('/', [BookingController::class, 'index'])->name('dashboard');


Route::get('/booking/create', [BookingController::class, 'create'])->name('jadwal.create');
Route::post('/booking/store', [BookingController::class, 'store'])->name('jadwal.store');
Route::get('/booking/export', [BookingController::class, 'export'])->name('jadwal.export');
Route::get('/api/sub-fields/{field}', function ($field) {
    return \App\Models\SubField::where('field_id', $field)->get();
});
Route::get('/api/sub-fields/{field}/{date}', [BookingController::class, 'getAvailableSubFields']);
