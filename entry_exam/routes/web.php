<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TopController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\Admin\TopController as AdminTopController;
use App\Http\Controllers\Admin\HotelController as AdminHotelController;
use App\Http\Controllers\Admin\BookingController;

/** user screen */
Route::get('/', [TopController::class, 'index'])->name('top');
Route::get('/{prefecture_name_alpha}/hotellist', [HotelController::class, 'showList'])->name('hotelList');
Route::get('/hotel/{hotel_id}', [HotelController::class, 'showDetail'])->name('hotelDetail');


/** Route Admin */
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminTopController::class, 'index'])->name('top');

    Route::prefix('hotel')->name('hotel.')->controller(AdminHotelController::class)->group(function () {

        // Search
        Route::get('/search', 'search')->name('search');
        Route::get('/search/result', 'searchResult')->name('search.result');
        Route::get('/detail/{id}', 'detail')->name('detail');

        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::post('/edit/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'delete')->name('delete');
    });
    Route::prefix('hotel')->name('hotel.')->controller(BookingController::class)->group(function () {
        Route::get('/bookings', 'index')->name('bookings');
        Route::match(['get', 'post'], '/bookings/search', 'index')->name('bookings.search');
        Route::get('/bookings/create', 'create')->name('bookings.create');
        Route::post('/bookings/store', 'store')->name('bookings.store');
        Route::get('/bookings/{id}/edit', 'edit')->name('bookings.edit');
        Route::post('/bookings/{id}/update', 'update')->name('bookings.update');
        Route::delete('/bookings/{id}/delete', 'delete')->name('bookings.delete');
    });
});
