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
        Schema::table('clients', function (Blueprint $table) {
            $table->boolean('verified_token')->default(0)->after('contact_via');
            $table->dateTime('verified_at')->nullable()->after('verified_token');
            $table->dropColumn(['code_at','code_token', 'code_access']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn(['verified_token', 'verified_at']);
            $table->dateTime('code_at')->nullable();
            $table->longText('code_token')->nullable();
            $table->string('code_access')->nullable();
        });
    }
};
