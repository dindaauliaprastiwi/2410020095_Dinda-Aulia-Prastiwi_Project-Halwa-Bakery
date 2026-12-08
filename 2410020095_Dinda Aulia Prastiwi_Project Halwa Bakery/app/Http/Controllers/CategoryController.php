<?php
namespace App\Http\Controllers;
use App\Models\Category; use Illuminate\Http\Request; use Illuminate\Validation\Rule;
class CategoryController extends Controller {
 public function index(){ $categories=Category::withCount('products')->latest()->paginate(12); return view('categories.index',compact('categories')); }
 public function create(){ $category=new Category(); return view('categories.form',compact('category')); }
 public function store(Request $r){ $d=$r->validate(['name'=>'required|string|max:100|unique:categories,name']); Category::create($d+['is_active'=>true]); return redirect()->route('categories.index')->with('success','Kategori ditambahkan.'); }
 public function edit(Category $kategori){ $category=$kategori; return view('categories.form',compact('category')); }
 public function update(Request $r, Category $kategori){ $d=$r->validate(['name'=>['required','string','max:100',Rule::unique('categories','name')->ignore($kategori->id)]]); $kategori->update($d); return redirect()->route('categories.index')->with('success','Kategori diperbarui.'); }
 public function destroy(Category $kategori){ $kategori->update(['is_active'=>false]); return back()->with('success','Kategori dinonaktifkan.'); }
}
