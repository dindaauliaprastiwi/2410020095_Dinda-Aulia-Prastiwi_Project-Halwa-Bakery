<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
class Product extends Model {
    protected $fillable=['category_id','name','sku','price','stock','is_active'];
    protected function casts(): array { return ['price'=>'integer','stock'=>'integer','is_active'=>'boolean']; }
    public function category(){ return $this->belongsTo(Category::class); }
    public function reduceStock(int $quantity): void {
        if ($quantity < 1 || $this->stock < $quantity) throw ValidationException::withMessages(['cart'=>'Stok '.$this->name.' tidak mencukupi.']);
        $this->decrement('stock', $quantity);
    }
}
