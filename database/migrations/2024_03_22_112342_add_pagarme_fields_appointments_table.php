<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->string('payment_order_id')->nullable()->after('client_id');
            $table->string('payment_code')->nullable()->after('payment_order_id');
            $table->string('payment_amount')->nullable()->after('payment_code');
            $table->text('payment_url')->nullable()->after('payment_amount');
            $table->string('payment_status')->nullable()->after('payment_url');
            $table->boolean('payment_has_charge')->default(0)->after('payment_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['payment_order_id','payment_code','payment_amount','payment_url','payment_status','payment_has_charge']);
        });
    }
};
