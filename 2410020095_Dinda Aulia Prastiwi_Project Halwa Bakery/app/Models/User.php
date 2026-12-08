<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class User extends Authenticatable {
    use HasFactory;
    protected $fillable = ['name','username','password','role','is_active'];
    protected $hidden = ['password','remember_token'];
    protected function casts(): array { return ['password'=>'hashed','is_active'=>'boolean']; }
    public function transactions() { return $this->hasMany(Transaction::class); }
    public function stockAdjustments() { return $this->hasMany(StockAdjustment::class); }
}
