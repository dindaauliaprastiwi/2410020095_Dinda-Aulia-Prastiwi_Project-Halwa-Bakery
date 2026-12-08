<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Transaction extends Model {
    protected $fillable=['user_id','invoice_no','trans_date','total','paid_amount','change_amount','payment_method'];
    protected function casts(): array { return ['trans_date'=>'datetime','total'=>'integer','paid_amount'=>'integer','change_amount'=>'integer']; }
    public function items(){ return $this->hasMany(TransactionItem::class); }
    public function user(){ return $this->belongsTo(User::class); }
    public function calculateTotal(): int { return (int)$this->items->sum(fn($item)=>$item->subtotal); }
    public static function calculateChange(int $total, int $paid, string $method): int {
        if ($method === 'cash' && $paid < $total) throw \Illuminate\Validation\ValidationException::withMessages(['paid_amount'=>'Nominal pembayaran kurang dari total.']);
        return $method === 'cash' ? $paid - $total : 0;
    }
}
