<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Booking extends Model {
 protected $fillable=['customer_id','beautician_id','service_id','start_time','end_time','price','status'];
 protected $casts=['start_time'=>'datetime','end_time'=>'datetime','price'=>'decimal:2'];
 public function service(){ return $this->belongsTo(Service::class); }
}
