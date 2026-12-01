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
        Schema::table('request_returns', function (Blueprint $table) {
            $table->unsignedBigInteger('admin_id')
                ->nullable()
                ->after('request_id')
                ->index()
                ->comment('Refers to USER_HRIS:hrd_employee.id');
            $table->string('method')->nullable()->change();
            $table->string('location')->nullable()->change();
        });

        Schema::table('request_handovers', function (Blueprint $table) {
            $table->unsignedBigInteger('admin_id')
                ->nullable()
                ->after('request_id')
                ->index()
                ->comment('Refers to USER_HRIS:hrd_employee.id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('request_handovers', function (Blueprint $table) {
            $table->dropIndex(['admin_id']);
            $table->dropColumn('admin_id');
        });

        Schema::table('request_returns', function (Blueprint $table) {
            $table->dropIndex(['admin_id']);
            $table->dropColumn('admin_id');
            $table->string('method')->nullable(false)->change();
            $table->string('location')->nullable(false)->change();
        });
    }
};
