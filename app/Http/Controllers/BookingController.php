<?php
namespace App\Http\Controllers;
use App\Models\Booking;
use App\Models\Service;
use App\Services\UsersGateway;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class BookingController extends Controller {
 private function scoped(Request $r){
  $a=$r->attributes->get('actor'); $q=Booking::with('service');
  if($a['role']==='customer') $q->where('customer_id',$a['id']);
  if($a['role']==='beautician') {
   abort_unless(!empty($a['beautician_id']),403,'Beautician profile required');
   $q->where('beautician_id',$a['beautician_id']);
  }
  return $q;
 }
 public function index(Request $r){
  $v=$r->validate(['status'=>'sometimes|required|in:pending,confirmed,cancelled,completed']);
  $q=$this->scoped($r);
  if(isset($v['status'])) $q->where('status',$v['status']);
  return $q->orderBy('start_time')->get();
 }
 public function show(Request $r,$id){ return $this->scoped($r)->findOrFail($id); }
 private function overlaps($id,$start,$end){ return Booking::where('beautician_id',$id)->where('status','!=','cancelled')->where('start_time','<',$end)->where('end_time','>',$start)->exists(); }
 private function within($hours,$start,$end){
  foreach($hours as $h){ if((int)$h['day_of_week']!==$start->dayOfWeek) continue;
   $from=Carbon::parse($start->toDateString().' '.$h['start_time']); $to=Carbon::parse($start->toDateString().' '.$h['end_time']);
   if($start->gte($from)&&$end->lte($to)) return true;
  } return false;
 }
 public function store(Request $r,UsersGateway $users){
  $a=$r->attributes->get('actor'); abort_unless($a['role']==='customer',403);
  $v=$r->validate(['service_id'=>'required|integer|exists:services,id','beautician_id'=>'required|integer|min:1','start_time'=>'required|date_format:Y-m-d H:i|after:now']);
  $start=Carbon::parse($v['start_time']); $hours=$users->hours($v['beautician_id'],$r->bearerToken());
  // MySQL advisory lock serializes reservations for the same beautician.
  $key='glowbook_booking_'.$v['beautician_id'];
  $lock=DB::selectOne('SELECT GET_LOCK(?, 10) AS acquired',[$key]); abort_unless((int)$lock->acquired===1,503,'Please retry');
  try { return DB::transaction(function() use($a,$v,$start,$hours){
   $service=Service::where('is_active',true)->lockForUpdate()->findOrFail($v['service_id']);
   $end=$start->copy()->addMinutes($service->duration_minutes);
   abort_unless($this->within($hours,$start,$end),422,'Outside working hours');
   abort_if($this->overlaps($v['beautician_id'],$start,$end),409,'Time slot already booked');
   $booking=Booking::create(['customer_id'=>$a['id'],'beautician_id'=>$v['beautician_id'],'service_id'=>$service->id,'start_time'=>$start,'end_time'=>$end,'price'=>$service->price,'status'=>'confirmed']);
   return response()->json($booking,201);
  }); } finally { DB::selectOne('SELECT RELEASE_LOCK(?) AS released',[$key]); }
 }
 public function availability(Request $r,UsersGateway $users){
  $v=$r->validate(['service_id'=>'required|integer|exists:services,id','beautician_id'=>'required|integer|min:1','date'=>'required|date_format:Y-m-d|after_or_equal:today']);
  $service=Service::where('is_active',true)->findOrFail($v['service_id']); $hours=$users->hours($v['beautician_id'],$r->bearerToken()); $slots=[];
  $start=Carbon::parse($v['date']); $limit=$start->copy()->addDay();
  for(;$start->lt($limit);$start->addMinutes(30)){
   $end=$start->copy()->addMinutes($service->duration_minutes);
   if($start->isFuture() && $this->within($hours,$start,$end) && !$this->overlaps($v['beautician_id'],$start,$end)) $slots[]=$start->format('Y-m-d H:i');
  } return response()->json(['slots'=>$slots]);
 }
 public function cancel(Request $r,$id){ return $this->transition($r,$id,'cancelled',['customer','admin']); }
 public function complete(Request $r,$id){ return $this->transition($r,$id,'completed',['beautician','admin']); }
 private function transition(Request $r,$id,$status,$roles){
  abort_unless(in_array($r->attributes->get('actor')['role'],$roles),403);
  return DB::transaction(function() use($r,$id,$status){
   $b=$this->scoped($r)->lockForUpdate()->findOrFail($id);
   abort_unless(in_array($b->status,['pending','confirmed']),409,'Invalid status change');
   if($status==='cancelled' && $r->attributes->get('actor')['role']==='customer') abort_unless($b->start_time->isFuture(),422,'Appointment already started');
   if($status==='completed') abort_unless($b->end_time->isPast(),422,'Appointment has not ended');
   $b->update(['status'=>$status]); return $b;
  });
 }
}
