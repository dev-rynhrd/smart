<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('assets')
            ->where('status', 'Assignment Tidak Valid')
            ->update(['status' => 'Assignment Tak Valid']);

        DB::table('asset_opnames')
            ->where('expected_status', 'Assignment Tidak Valid')
            ->update(['expected_status' => 'Assignment Tak Valid']);

        DB::table('asset_opnames')
            ->where('observed_status', 'Assignment Tidak Valid')
            ->update(['observed_status' => 'Assignment Tak Valid']);

        DB::table('asset_lifecycles')
            ->where('status', 'Assignment Tidak Valid')
            ->update(['status' => 'Assignment Tak Valid']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('assets')
            ->where('status', 'Assignment Tak Valid')
            ->update(['status' => 'Assignment Tidak Valid']);

        DB::table('asset_opnames')
            ->where('expected_status', 'Assignment Tak Valid')
            ->update(['expected_status' => 'Assignment Tidak Valid']);

        DB::table('asset_opnames')
            ->where('observed_status', 'Assignment Tak Valid')
            ->update(['observed_status' => 'Assignment Tidak Valid']);

        DB::table('asset_lifecycles')
            ->where('status', 'Assignment Tak Valid')
            ->update(['status' => 'Assignment Tidak Valid']);
    }
};
