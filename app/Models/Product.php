<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Product extends Model {
 protected $fillable=['sku','division','name','selling_price','active'];
 protected function casts(): array { return ['selling_price'=>'decimal:2','active'=>'boolean']; }
 public function orders(): HasMany { return $this->hasMany(FinancialOrder::class); }
}
