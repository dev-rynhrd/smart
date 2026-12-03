<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->boolean('allow_direct_opname_transfer')
                ->default(false)
                ->after('name')
                ->comment('Whether LT assignment transfers discovered during Asset Opname execute directly without DM approval');
        });

        Schema::create('asset_opnames', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();
            $table->unsignedBigInteger('auditor_id')->index()->comment('Refers to USER_HRIS:hrd_employee.id');
            $table->string('outcome', 50)->comment('sesuai | perubahan_fisik | pengembalian_tidak_tercatat | assignment_tidak_valid | transfer_langsung | transfer_approval_dm');
            $table->string('resolution_status', 50)->default('selesai')->index()->comment('selesai | perlu_tindak_lanjut | menunggu_dm | ditolak');
            $table->string('expected_status')->nullable();
            $table->string('observed_status')->nullable();
            $table->unsignedBigInteger('expected_holder_id')->nullable()->index()->comment('Refers to USER_HRIS:hrd_employee.id');
            $table->unsignedBigInteger('observed_holder_id')->nullable()->index()->comment('Refers to USER_HRIS:hrd_employee.id');
            $table->foreignId('expected_location_id')->nullable()->constrained('locations')->noActionOnDelete();
            $table->foreignId('observed_location_id')->nullable()->constrained('locations')->noActionOnDelete();
            $table->string('expected_condition')->nullable();
            $table->string('observed_condition')->nullable();
            $table->foreignId('from_fulfillment_id')->nullable()->constrained('request_fulfillments')->noActionOnDelete();
            $table->foreignId('to_request_id')->nullable()->constrained('requests')->noActionOnDelete();
            $table->text('note')->nullable();
            $table->dateTime('audited_at')->index();
            $table->unsignedBigInteger('resolved_by')->nullable()->index()->comment('Refers to USER_HRIS:hrd_employee.id');
            $table->dateTime('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['asset_id', 'audited_at'], 'asset_opnames_asset_audited_idx');
            $table->index(['resolution_status', 'audited_at'], 'asset_opnames_resolution_audited_idx');
        });

        Schema::create('asset_opname_transfer_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opname_id')->constrained('asset_opnames')->cascadeOnDelete();
            $table->foreignId('asset_id')->constrained('assets')->noActionOnDelete();
            $table->unsignedBigInteger('requester_id')->index()->comment('Refers to USER_HRIS:hrd_employee.id');
            $table->unsignedBigInteger('approver_id')->nullable()->index()->comment('Refers to USER_HRIS:hrd_employee.id');
            $table->string('decision', 30)->default('pending')->index()->comment('pending | approved | rejected');
            $table->text('admin_note')->nullable();
            $table->text('dm_note')->nullable();
            $table->dateTime('requested_at');
            $table->dateTime('decided_at')->nullable();
            $table->timestamps();

            $table->index(['decision', 'requested_at'], 'aota_decision_requested_idx');
        });

        Schema::table('requests', function (Blueprint $table) {
            $table->dropIndex(['approver_id']);
        });

        Schema::table('requests', function (Blueprint $table) {
            $table->unsignedBigInteger('approver_id')->nullable()->change();
            $table->string('origin', 50)->default('user')->after('status')->index()->comment('user | manual | opname_transfer');
            $table->foreignId('opname_id')->nullable()->after('origin')->constrained('asset_opnames')->noActionOnDelete();
        });

        Schema::table('requests', function (Blueprint $table) {
            $table->index('approver_id');
        });

        DB::table('requests')
            ->whereNotNull('form_url')
            ->update(['origin' => 'manual']);

        Schema::table('request_returns', function (Blueprint $table) {
            $table->string('proof_url')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('request_returns', function (Blueprint $table) {
            $table->string('proof_url')->nullable(false)->change();
        });

        Schema::table('requests', function (Blueprint $table) {
            $table->dropForeign(['opname_id']);
            $table->dropIndex(['origin']);
            $table->dropColumn(['opname_id', 'origin']);
        });

        Schema::dropIfExists('asset_opname_transfer_approvals');
        Schema::dropIfExists('asset_opnames');

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('allow_direct_opname_transfer');
        });
    }
};
