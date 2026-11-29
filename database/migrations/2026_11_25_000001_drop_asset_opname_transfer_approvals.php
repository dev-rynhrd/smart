<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('asset_opname_transfer_approvals');

        if (Schema::hasColumn('categories', 'allow_direct_opname_transfer')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->dropColumn('allow_direct_opname_transfer');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('categories', 'allow_direct_opname_transfer')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->boolean('allow_direct_opname_transfer')->default(false)->after('name');
            });
        }

        if (!Schema::hasTable('asset_opname_transfer_approvals')) {
            Schema::create('asset_opname_transfer_approvals', function (Blueprint $table) {
                $table->id();
                $table->foreignId('opname_id')->constrained('asset_opnames')->cascadeOnDelete();
                $table->foreignId('asset_id')->constrained('assets')->noActionOnDelete();
                $table->foreignId('requester_id')->constrained('users')->noActionOnDelete();
                $table->foreignId('approver_id')->nullable()->constrained('users')->noActionOnDelete();
                $table->string('decision', 20)->default('pending');
                $table->text('admin_note')->nullable();
                $table->text('dm_note')->nullable();
                $table->timestamp('requested_at')->nullable();
                $table->timestamp('decided_at')->nullable();
                $table->timestamps();

                $table->index(['decision', 'requested_at']);
            });
        }
    }
};
