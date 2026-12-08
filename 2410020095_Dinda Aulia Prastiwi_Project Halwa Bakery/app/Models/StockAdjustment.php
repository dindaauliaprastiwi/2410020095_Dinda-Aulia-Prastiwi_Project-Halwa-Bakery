<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StockAdjustment extends Model {
    public const UPDATED_AT = null;
    protected $fillable = ['product_id','user_id','quantity','reason','stock_before','stock_after'];
    protected function casts(): array { return ['quantity'=>'integer','stock_before'=>'integer','stock_after'=>'integer','created_at'=>'datetime']; }
    public function product(){ return $this->belongsTo(Product::class); }
    public function user(){ return $this->belongsTo(User::class); }
}
