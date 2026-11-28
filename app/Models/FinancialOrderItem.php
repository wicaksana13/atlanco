<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class FinancialOrderItem extends Model {
 protected $fillable=['financial_order_id','product_id','division','product_name','description','quantity','unit_price','subtotal'];
 protected function casts(): array { return ['unit_price'=>'decimal:2','subtotal'=>'decimal:2']; }
 public function order(): BelongsTo { return $this->belongsTo(FinancialOrder::class,'financial_order_id'); }
 public function product(): BelongsTo { return $this->belongsTo(Product::class); }
}
