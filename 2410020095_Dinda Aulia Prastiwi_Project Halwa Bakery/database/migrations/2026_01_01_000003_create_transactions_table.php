<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('invoice_no', 40)->unique();
            $table->dateTime('trans_date')->index();
            $table->unsignedBigInteger('total');
            $table->unsignedBigInteger('paid_amount');
            $table->unsignedBigInteger('change_amount')->default(0);
            $table->enum('payment_method', ['cash','qris','transfer']);
            $table->timestamps();
        });
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE transactions ADD CONSTRAINT chk_pay CHECK (paid_amount >= total AND change_amount >= 0)');
        }
    }
    public function down(): void { Schema::dropIfExists('transactions'); }
};
