<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/bookings');
});

Route::get('/bookings', function (Request $request) {
    $lang = $request->query('lang');

    if (in_array($lang, ['ar', 'en'], true)) {
        $request->session()->put('locale', $lang);
    }

    app()->setLocale($request->session()->get('locale', 'en'));

    return view('bookings');
})->name('bookings.index');
