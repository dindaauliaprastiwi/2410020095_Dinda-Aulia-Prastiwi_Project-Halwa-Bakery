<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->integer('quantity');
            $table->string('reason', 255);
            $table->unsignedInteger('stock_before');
            $table->unsignedInteger('stock_after');
            $table->timestamp('created_at')->useCurrent();
        });
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            \Illuminate\Support\Facades\DB::statement('ALTER TABLE stock_adjustments ADD CONSTRAINT chk_stock_adjustment_quantity CHECK (quantity <> 0)');
        }
    }
    public function down(): void { Schema::dropIfExists('stock_adjustments'); }
};
