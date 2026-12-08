<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder; use App\Models\User; use App\Models\Category; use App\Models\Product;
class DatabaseSeeder extends Seeder {
 public function run():void {
  User::updateOrCreate(['username'=>'pemilik'],['name'=>'Pemilik Halwa Bakery','password'=>'Halwa12345','role'=>'pemilik','is_active'=>true]);
  User::updateOrCreate(['username'=>'kasir'],['name'=>'Kasir Halwa Bakery','password'=>'Halwa12345','role'=>'kasir','is_active'=>true]);
  $cat=Category::firstOrCreate(['name'=>'Roti'],['is_active'=>true]);
  $pastri=Category::firstOrCreate(['name'=>'Pastri'],['is_active'=>true]);
  foreach([['Roti Tawar',27000,20,$cat],['Roti Cokelat',8000,30,$cat],['Croissant Keju',20000,10,$pastri],['Donat Gula',7000,25,$pastri]] as [$name,$price,$stock,$category]) Product::firstOrCreate(['category_id'=>$category->id,'name'=>$name],['price'=>$price,'stock'=>$stock,'is_active'=>true]);
 }
}
