<?php
namespace App\Http\Middleware;
use Closure;
use App\Services\UsersGateway;
class BookingAuth {
 public function handle($request,Closure $next){
  $user=app(UsersGateway::class)->identity($request->bearerToken());
  abort_unless(isset($user['id'],$user['role']) && ($user['is_active']??true),401);
  abort_unless(in_array($user['role'],['admin','customer','beautician']),403);
  $request->attributes->set('actor',$user); return $next($request);
 }
}
