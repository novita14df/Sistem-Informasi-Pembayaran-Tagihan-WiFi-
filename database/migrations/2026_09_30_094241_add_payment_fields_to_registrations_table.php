<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::table('registrations', function (Blueprint $table) {
        $table->string('payment_method')->default('qris')->after('package');
        $table->string('proof_of_payment')->nullable()->after('payment_method');
    });
}
};
