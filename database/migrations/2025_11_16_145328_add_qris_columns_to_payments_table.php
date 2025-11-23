<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('qris_url')->nullable()->after('payment_proof');
            $table->string('qris_reference')->nullable()->after('qris_url');
            $table->timestamp('expired_at')->nullable()->after('qris_reference');
        });
    }

    public function down()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['qris_url', 'qris_reference', 'expired_at']);
        });
    }
};