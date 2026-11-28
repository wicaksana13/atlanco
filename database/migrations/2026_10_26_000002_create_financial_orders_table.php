<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (!Schema::hasTable('financial_orders')) Schema::create('financial_orders', function(Blueprint $table) {
   $table->id(); $table->string('order_code',40)->unique(); $table->date('input_date'); $table->date('deadline');
   $table->string('customer_name',120); $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
   $table->string('division',40); $table->string('product_name',150); $table->unsignedInteger('quantity');
   $table->decimal('unit_price',14,2); $table->decimal('gross_revenue',16,2); $table->decimal('dp_amount',16,2)->default(0);
   $table->decimal('settlement_amount',16,2)->default(0); $table->decimal('material_cost_per_unit',14,2)->default(0);
   $table->unsignedInteger('material_quantity')->default(0); $table->decimal('total_material_cost',16,2)->default(0);
   $table->string('other_cost_name',120)->nullable(); $table->decimal('other_cost_per_unit',14,2)->default(0);
   $table->unsignedInteger('other_cost_quantity')->default(0); $table->decimal('total_other_cost',16,2)->default(0);
   $table->decimal('gross_profit',16,2)->default(0); $table->text('notes')->nullable(); $table->timestamps();
   $table->index(['input_date','division']);
  });
 }
 public function down(): void { /* intentionally non-destructive */ }
};
