<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('bills', function (Blueprint $table) {
        $table->id();
        $table->string('customer_id'); // ID Pelanggan, contoh: SW-1001
        $table->string('month');       // Contoh: Oktober 2026
        $table->integer('amount');     // Nominal tagihan, contoh: 150000
        $table->string('status')->default('UNPAID'); // UNPAID, PENDING_VERIFICATION, PAID
        $table->string('payment_method')->nullable();
        $table->string('proof_of_payment')->nullable();
        $table->timestamps();
    });
}};
