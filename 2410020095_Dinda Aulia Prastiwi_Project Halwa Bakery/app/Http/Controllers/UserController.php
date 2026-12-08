<?php
namespace App\Http\Controllers;
use App\Models\User; use Illuminate\Http\Request; use Illuminate\Validation\Rule;
class UserController extends Controller {
 public function index(){ $users=User::latest()->paginate(15); return view('users.index',compact('users')); }
 public function create(){ $user=new User(); return view('users.form',compact('user')); }
 public function store(Request $r){ $d=$r->validate(['name'=>'required|string|max:120','username'=>'required|string|max:50|unique:users,username','password'=>'required|string|min:8','role'=>'required|in:pemilik,kasir']); User::create($d+['is_active'=>true]); return redirect()->route('users.index')->with('success','Pengguna ditambahkan.'); }
 public function edit(User $pengguna){ $user=$pengguna; return view('users.form',compact('user')); }
 public function update(Request $r, User $pengguna){ $d=$r->validate(['name'=>'required|string|max:120','username'=>['required','string','max:50',Rule::unique('users','username')->ignore($pengguna->id)],'password'=>'nullable|string|min:8','role'=>'required|in:pemilik,kasir']); if(empty($d['password'])) unset($d['password']); $pengguna->update($d); return redirect()->route('users.index')->with('success','Data pengguna diperbarui.'); }
 public function destroy(User $pengguna){ abort_if($pengguna->id===auth()->id(),422,'Tidak dapat menonaktifkan akun sendiri.'); $pengguna->update(['is_active'=>false]); return back()->with('success','Akun dinonaktifkan.'); }
}
