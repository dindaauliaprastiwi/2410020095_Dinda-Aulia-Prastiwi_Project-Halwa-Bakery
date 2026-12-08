<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TransactionItem extends Model {
    protected $fillable=['transaction_id','product_id','product_name','quantity','unit_price','subtotal'];
    protected function casts(): array { return ['quantity'=>'integer','unit_price'=>'integer','subtotal'=>'integer']; }
    public function transaction(){ return $this->belongsTo(Transaction::class); }
    public function product(){ return $this->belongsTo(Product::class); }
    public function getSubtotalAttribute(): int { return (int)$this->quantity * (int)$this->unit_price; }
}
