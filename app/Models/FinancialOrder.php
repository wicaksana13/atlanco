<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class FinancialOrder extends Model {
 protected $fillable=['order_code','input_date','deadline','customer_name','product_id','division','product_name','quantity','unit_price','gross_revenue','dp_amount','settlement_amount','material_cost_per_unit','material_quantity','total_material_cost','other_cost_name','other_cost_per_unit','other_cost_quantity','total_other_cost','gross_profit','notes'];
 protected function casts(): array { return ['input_date'=>'date','deadline'=>'date','unit_price'=>'decimal:2','gross_revenue'=>'decimal:2','dp_amount'=>'decimal:2','settlement_amount'=>'decimal:2','material_cost_per_unit'=>'decimal:2','total_material_cost'=>'decimal:2','other_cost_per_unit'=>'decimal:2','total_other_cost'=>'decimal:2','gross_profit'=>'decimal:2']; }
 public function product(): BelongsTo { return $this->belongsTo(Product::class); }
 public function items(): HasMany { return $this->hasMany(FinancialOrderItem::class, 'financial_order_id'); }
}
