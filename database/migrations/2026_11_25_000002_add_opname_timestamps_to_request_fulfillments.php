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
        Schema::table('request_fulfillments', function (Blueprint $table) {
            $table->dateTime('opname_transfer_to_at')->nullable()->after('handover_id');
            $table->dateTime('opname_transfer_from_at')->nullable()->after('return_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('request_fulfillments', function (Blueprint $table) {
            $table->dropColumn(['opname_transfer_to_at', 'opname_transfer_from_at']);
        });
    }
};
