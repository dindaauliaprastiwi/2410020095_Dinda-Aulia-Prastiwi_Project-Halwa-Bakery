<?php
namespace App\Http\Controllers;
use App\Models\Product; use App\Models\StockAdjustment; use Illuminate\Http\Request; use Illuminate\Support\Facades\DB;
class StockController extends Controller {
 public function index(){ $products=Product::where('is_active',true)->orderBy('name')->get(); $adjustments=StockAdjustment::with(['product','user'])->latest()->paginate(15); return view('stock.index',compact('products','adjustments')); }
 public function store(Request $r){
  $d=$r->validate(['product_id'=>'required|exists:products,id','quantity'=>'required|integer|not_in:0','reason'=>'required|string|max:255']);
  DB::transaction(function() use($d,$r){ $p=Product::whereKey($d['product_id'])->lockForUpdate()->firstOrFail(); $before=$p->stock; $after=$before+(int)$d['quantity']; if($after<0) throw \Illuminate\Validation\ValidationException::withMessages(['quantity'=>'Stok tidak boleh menjadi negatif.']); $p->update(['stock'=>$after]); StockAdjustment::create(['product_id'=>$p->id,'user_id'=>$r->user()->id,'quantity'=>$d['quantity'],'reason'=>$d['reason'],'stock_before'=>$before,'stock_after'=>$after]); });
  return back()->with('success','Penyesuaian stok tersimpan.');
 }
}
