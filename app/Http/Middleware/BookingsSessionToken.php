<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class BookingsSessionToken {
    public function handle(Request $request, Closure $next) {
        $token = $request->session()->get('bookings_token');
        abort_unless($token,401,'Login required');
        $request->headers->set('Authorization','Bearer '.$token);
        return $next($request);
    }
}
