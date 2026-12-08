<?php
namespace App\Http\Controllers;
use App\Models\Product; use App\Models\Transaction; use App\Models\TransactionItem; use Illuminate\Http\Request; use Illuminate\Support\Facades\DB; use Illuminate\Support\Str;
class TransactionController extends Controller {
 public function create(){ $products=Product::with('category')->where('is_active',true)->whereHas('category',fn($q)=>$q->where('is_active',true))->orderBy('name')->get(); return view('transactions.create',compact('products')); }
 public function store(Request $r){
  $d=$r->validate(['cart'=>'required|array|min:1','cart.*.product_id'=>'required|integer|exists:products,id,is_active,1','cart.*.quantity'=>'required|integer|min:1','payment_method'=>'required|in:cash,qris,transfer','paid_amount'=>'nullable|integer|min:0']);
  $transaction=DB::transaction(function() use($d,$r){
   $items=[]; $total=0;
   // Gabungkan baris produk yang sama agar validasi stok selalu menghitung jumlah total.
   $quantities=[];
   foreach($d['cart'] as $row){
    $id=(int)$row['product_id'];
    $quantities[$id]=($quantities[$id]??0)+(int)$row['quantity'];
   }
   foreach($quantities as $productId=>$quantity){
    $p=Product::with('category')->whereKey($productId)->lockForUpdate()->firstOrFail();
    if(!$p->is_active || !$p->category || !$p->category->is_active || $p->stock < $quantity) throw \Illuminate\Validation\ValidationException::withMessages(['cart'=>'Stok '.$p->name.' tidak mencukupi.']);
    $subtotal=$p->price*$quantity;
    $total+=$subtotal;
    $items[]=[$p,$quantity,$subtotal];
   }
   $paid=$d['payment_method']==='cash'?(int)($d['paid_amount']??0):$total;
   $change=Transaction::calculateChange($total,$paid,$d['payment_method']);
   $t=Transaction::create(['user_id'=>$r->user()->id,'invoice_no'=>'HB-'.now()->format('YmdHis').'-'.Str::upper(Str::random(4)),'trans_date'=>now(),'total'=>$total,'paid_amount'=>$paid,'change_amount'=>$change,'payment_method'=>$d['payment_method']]);
   foreach($items as [$p,$qty,$subtotal]){ TransactionItem::create(['transaction_id'=>$t->id,'product_id'=>$p->id,'product_name'=>$p->name,'quantity'=>$qty,'unit_price'=>$p->price,'subtotal'=>$subtotal]); $p->reduceStock($qty); }
   return $t;
  },3);
  return redirect()->route('transactions.receipt',$transaction)->with('success','Transaksi berhasil disimpan.');
 }
 public function receipt(Transaction $transaction){ $transaction->load(['items','user']); return view('transactions.receipt',compact('transaction')); }
 public function index(Request $r){ $filters=$r->validate(['from'=>'nullable|date','to'=>'nullable|date|after_or_equal:from','search'=>'nullable|string|max:40']); $q=Transaction::with('user')->withCount('items')->latest('trans_date'); if($filters['from']??null)$q->whereDate('trans_date','>=',$filters['from']); if($filters['to']??null)$q->whereDate('trans_date','<=',$filters['to']); if($filters['search']??null)$q->where('invoice_no','like','%'.$filters['search'].'%'); $transactions=$q->paginate(15)->withQueryString(); return view('transactions.index',compact('transactions')); }
}
