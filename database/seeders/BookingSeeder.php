<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Service;
class BookingSeeder extends Seeder {
 public function run(): void {
  foreach([['Haircut',80,30],['Hair Styling',120,60],['Manicure',70,45],['Pedicure',90,45],['Facial',150,60],['Hair Coloring',250,120]] as [$name,$price,$duration]) Service::firstOrCreate(['name'=>$name],['price'=>$price,'duration_minutes'=>$duration,'is_active'=>true]);
 }
}
