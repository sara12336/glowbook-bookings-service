<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BookingController;
use App\Http\Middleware\BookingAuth;
Route::middleware(BookingAuth::class)->group(function(){
 Route::get('identity',function(\Illuminate\Http\Request $r){ return response()->json($r->attributes->get('actor')); });
 Route::get('beauticians',function(\Illuminate\Http\Request $r,\App\Services\UsersGateway $users){ return response()->json($users->beauticians($r->bearerToken())); });
 Route::get('services',[ServiceController::class,'index']);
 Route::post('services',[ServiceController::class,'store']);
 Route::patch('services/{service}',[ServiceController::class,'update']);
 Route::delete('services/{service}',[ServiceController::class,'destroy']);
 Route::get('availability',[BookingController::class,'availability']);
 Route::get('bookings',[BookingController::class,'index']);
 Route::get('bookings/{id}',[BookingController::class,'show']);
 Route::post('bookings',[BookingController::class,'store']);
 Route::patch('bookings/{id}/cancel',[BookingController::class,'cancel']);
 Route::patch('bookings/{id}/complete',[BookingController::class,'complete']);
});
