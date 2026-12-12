<?php
namespace App\Services;
use Illuminate\Support\Facades\Http;
class UsersGateway {
 public function identity($token){
  abort_unless($token,401,'Bearer token required');
  if(config('glowbook.demo') && app()->environment('local')){
   $users=['demo-admin'=>['id'=>1,'role'=>'admin'],'demo-customer'=>['id'=>2,'role'=>'customer'],'demo-beautician'=>['id'=>3,'role'=>'beautician'],'demo-customer2'=>['id'=>4,'role'=>'customer']];
   abort_unless(isset($users[$token]),401); return $users[$token];
  }
  return $this->get('/me',$token);
 }
 public function hours($id,$token){
  if(config('glowbook.demo') && app()->environment('local')){
   abort_unless((int)$id===3,422,'Unknown beautician');
   return array_map(fn($day)=>['day_of_week'=>$day,'start_time'=>'09:00:00','end_time'=>'18:00:00'],range(0,6));
  }
  return $this->get('/beauticians/'.$id.'/working-hours',$token)['working_hours'];
 }
 private function get($path,$token){
  try { $response=Http::acceptJson()->withToken($token)->timeout(5)->get(rtrim(config('glowbook.users_url'),'/').$path); }
  catch(\Illuminate\Http\Client\ConnectionException $e){ abort(503,'Users service unavailable'); }
  abort_unless($response->successful(),in_array($response->status(),[401,403,404])?$response->status():503,'Users API rejected request');
  return $response->json('data') ?? $response->json();
 }
}
