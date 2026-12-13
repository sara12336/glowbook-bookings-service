<?php
namespace App\Services;
use Illuminate\Support\Facades\Http;
class UsersGateway {
 public function identity($token){
  abort_unless($token,401,'Bearer token required');
  if(config('glowbook.demo') && app()->environment('local')){
   $users=['demo-admin'=>['id'=>1,'role'=>'admin'],'demo-customer'=>['id'=>2,'role'=>'customer'],'demo-beautician'=>['id'=>3,'role'=>'beautician','beautician_id'=>3],'demo-customer2'=>['id'=>4,'role'=>'customer']];
   abort_unless(isset($users[$token]),401); return $users[$token];
  }
  return $this->get('/me',$token);
 }
 public function hours($id,$token){
  if(config('glowbook.demo') && app()->environment('local')){
   abort_unless((int)$id===3,422,'Unknown beautician');
   return array_map(fn($day)=>['day_of_week'=>$day,'start_time'=>'09:00:00','end_time'=>'18:00:00'],range(0,6));
  }
  $result=$this->get('/beauticians/'.$id.'/working-hours',$token);
  abort_unless(is_array($result['working_hours']??null),502,'Invalid working hours response');
  $days=['sunday'=>0,'monday'=>1,'tuesday'=>2,'wednesday'=>3,'thursday'=>4,'friday'=>5,'saturday'=>6];
  $hours=[];
  foreach($result['working_hours'] as $h){
   $day=$h['day_of_week']??$days[strtolower(trim((string)($h['day']??'')))]??null;
   if($day===null || !in_array((string)$day,['0','1','2','3','4','5','6'],true)) continue;
   if(!isset($h['start_time'],$h['end_time'])) continue;
   $h['day_of_week']=(int)$day; $hours[]=$h;
  }
  return $hours;
 }
 public function beauticians($token){
  if(config('glowbook.demo') && app()->environment('local')) return [['id'=>3,'user'=>['name'=>'Demo beautician']]];
  return $this->get('/beauticians',$token);
 }
 private function get($path,$token){
  try { $response=Http::acceptJson()->withToken($token)->timeout(30)->get(rtrim(config('glowbook.users_url'),'/').$path); }
  catch(\Illuminate\Http\Client\ConnectionException $e){ abort(503,'Users service unavailable'); }
  abort_unless($response->successful(),in_array($response->status(),[401,403,404])?$response->status():503,'Users API rejected request');
  return $response->json('data') ?? $response->json();
 }
}
