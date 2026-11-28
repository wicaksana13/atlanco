<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (!Schema::hasTable('products')) Schema::create('products', function(Blueprint $table) {
   $table->id(); $table->string('sku')->unique(); $table->string('division',40); $table->string('name',150);
   $table->decimal('selling_price',14,2)->default(0); $table->boolean('active')->default(true); $table->timestamps();
  });
 }
 public function down(): void { /* intentionally non-destructive */ }
};
