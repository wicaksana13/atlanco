<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { if (!Schema::hasTable('financial_order_items')) Schema::create('financial_order_items', function(Blueprint $table) {
  $table->id(); $table->foreignId('financial_order_id')->constrained('financial_orders')->cascadeOnDelete();
  $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
  $table->string('division',40); $table->string('product_name',150); $table->string('description',255)->nullable();
  $table->unsignedInteger('quantity'); $table->decimal('unit_price',14,2); $table->decimal('subtotal',16,2);
  $table->timestamps(); $table->index(['financial_order_id','id']);
 }); }
 public function down(): void { /* intentionally non-destructive */ }
};
