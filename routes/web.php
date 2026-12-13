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

Route::post('/bookings/login', function (Request $request) {
    abort_if(config('glowbook.demo') && app()->environment('local'), 403);
    $data = $request->validate(['email'=>'required|email','password'=>'required|string']);
    try {
        $response = \Illuminate\Support\Facades\Http::acceptJson()->timeout(5)
            ->post(rtrim(config('glowbook.users_url'), '/').'/login', $data);
    } catch (\Illuminate\Http\Client\ConnectionException $e) {
        return response()->json(['message'=>'Users service unavailable'],503);
    }
    if (!$response->successful()) return response()->json(['message'=>'Login failed'], $response->status());
    $token = $response->json('token');
    abort_unless(is_string($token) && $token !== '',502,'Invalid login response');
    $request->session()->regenerate();
    $request->session()->put('bookings_token',$token);
    return response()->json(['message'=>'Login successful']);
})->middleware('throttle:5,1');

Route::post('/bookings/logout', function (Request $request) {
    $token=$request->session()->pull('bookings_token');
    if ($token) {
        try { \Illuminate\Support\Facades\Http::acceptJson()->withToken($token)->timeout(5)
            ->post(rtrim(config('glowbook.users_url'),'/').'/logout'); }
        catch (\Illuminate\Http\Client\ConnectionException $e) {}
    }
    $request->session()->regenerate();
    return response()->json(['message'=>'Signed out locally']);
});

Route::prefix('bookings/backend')->middleware(\App\Http\Middleware\BookingsSessionToken::class)->group(function () {
    require __DIR__.'/api.php';
});
