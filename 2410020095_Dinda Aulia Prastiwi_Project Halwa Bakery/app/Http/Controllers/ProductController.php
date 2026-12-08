<?php
namespace App\Http\Controllers;
use App\Models\Product; use App\Models\Category; use Illuminate\Http\Request; use Illuminate\Validation\Rule;
class ProductController extends Controller {
 public function index(){ $products=Product::with('category')->latest()->paginate(12); return view('products.index',compact('products')); }
 public function create(){ $product=new Product(); $categories=Category::where('is_active',true)->get(); return view('products.form',compact('product','categories')); }
 public function store(Request $r){ $d=$r->validate(['category_id'=>'required|exists:categories,id,is_active,1','name'=>['required','string','max:120',Rule::unique('products','name')->where(fn($q)=>$q->where('category_id',$r->input('category_id')))],'sku'=>'nullable|string|max:40|unique:products,sku','price'=>'required|integer|min:0','stock'=>'required|integer|min:0']); Product::create($d+['is_active'=>true]); return redirect()->route('products.index')->with('success','Produk berhasil ditambahkan.'); }
 public function edit(Product $produk){ $product=$produk; $categories=Category::where('is_active',true)->get(); return view('products.form',compact('product','categories')); }
 public function update(Request $r, Product $produk){ $d=$r->validate(['category_id'=>'required|exists:categories,id,is_active,1','name'=>['required','string','max:120',Rule::unique('products','name')->where(fn($q)=>$q->where('category_id',$r->input('category_id')))->ignore($produk->id)],'sku'=>['nullable','string','max:40',Rule::unique('products','sku')->ignore($produk->id)],'price'=>'required|integer|min:0']); $produk->update($d); return redirect()->route('products.index')->with('success','Produk diperbarui.'); }
 public function destroy(Product $produk){ $produk->update(['is_active'=>false]); return back()->with('success','Produk dinonaktifkan; riwayat transaksi tetap tersimpan.'); }
}
