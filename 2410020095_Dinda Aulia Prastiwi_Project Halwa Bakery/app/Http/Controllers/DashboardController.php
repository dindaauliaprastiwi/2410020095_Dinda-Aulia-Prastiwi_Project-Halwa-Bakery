<?php
namespace App\Http\Controllers;
use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
class DashboardController extends Controller {
 public function index(){
  $today=Transaction::whereDate('trans_date',today())->sum('total');
  $count=Transaction::whereDate('trans_date',today())->count();
  $low=Product::where('is_active',true)->where('stock','<=',5)->count();
  $recent=Transaction::with('user')->latest('trans_date')->limit(8)->get();
  $daily=Transaction::selectRaw('DATE(trans_date) as day, SUM(total) as total')->where('trans_date','>=',now()->subDays(6))->groupBy('day')->orderBy('day')->get();
  return view('dashboard',compact('today','count','low','recent','daily'));
 }
}
