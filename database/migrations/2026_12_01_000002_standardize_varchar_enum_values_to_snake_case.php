<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Value mapping tables (legacy -> canonical snake_case).
     */
    private const ACTIVE_STATUS_MAP = [
        'Belum Aktif' => 'belum_aktif',
        'Aktif' => 'aktif',
        'Tidak Aktif' => 'tidak_aktif',
    ];

    private const ASSET_STATUS_MAP = [
        'Belum Diverifikasi' => 'belum_diverifikasi',
        'Verifikasi Ditolak' => 'verifikasi_ditolak',
        'Tersedia' => 'tersedia',
        'Di-assign (LT)' => 'di_assign_lt',
        'Dipinjam (ST)' => 'dipinjam_st',
        'Dipinjam (sewa)' => 'dipinjam_sewa',
        'Assignment Tak Valid' => 'assignment_tak_valid',
        'Assignment Tidak Valid' => 'assignment_tak_valid',
        'Lisensi Kedaluwarsa' => 'lisensi_kedaluwarsa',
        'Dihapus' => 'dihapus',
    ];

    private const APPROVAL_STATUS_MAP = [
        'Pending:DM' => 'pending_dm',
        'Pending:BoD/BoC' => 'pending_bod_boc',
    ];

    private const CONDITION_MAP = [
        'Bagus' => 'bagus',
        'Rusak' => 'rusak',
        'Ditandai Rusak Total' => 'ditandai_rusak_total',
        'Rusak Total' => 'rusak_total',
        'Hilang' => 'hilang',
    ];

    private const BORROWING_TYPE_MAP = [
        'LT' => 'lt',
        'ST' => 'st',
    ];

    private const CLASSIFICATION_MAP = [
        'Aset' => 'aset',
        'Inventaris' => 'inventaris',
    ];

    private const BURDEN_MAP = [
        'Corporate' => 'corporate',
        'Project' => 'project',
    ];

    private const ENTRY_TYPE_MAP = [
        'Procurement' => 'procurement',
        'Hibah' => 'hibah',
    ];

    private const MAINTENANCE_TYPE_MAP = [
        'Preventive' => 'preventive',
        'Corrective' => 'corrective',
    ];

    private const MAINTENANCE_SOURCE_MAP = [
        'SMART' => 'smart',
        'TiSu' => 'tisu',
    ];

    private const LIFECYCLE_ACTION_MAP = [
        'Registrasi' => 'registrasi',
        'Perubahan status' => 'perubahan_status',
        'Perubahan kondisi' => 'perubahan_kondisi',
        'Perubahan garansi' => 'perubahan_garansi',
        'Quality Control' => 'quality_control',
        'Pemindahan' => 'pemindahan',
        'Peminjaman' => 'peminjaman',
        'Pengembalian' => 'pengembalian',
        'Pengembalian Assignment' => 'pengembalian_assignment',
        'Pemeliharaan' => 'pemeliharaan',
        'Approval' => 'approval',
        'Persetujuan' => 'persetujuan',
        'Penolakan' => 'penolakan',
        'Assignment' => 'assignment',
        'Stock Opname' => 'stock_opname',
    ];

    private const REQUEST_STATUS_MAP = [
        'reject' => 'rejected',
        'cancel' => 'cancelled',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->updateColumnDefaults(true);

        $this->mapColumnValues('lots', 'entry_type', self::ENTRY_TYPE_MAP);
        $this->mapColumnValues('lots', 'burden', self::BURDEN_MAP);

        $this->mapColumnValues('assets', 'active_status', self::ACTIVE_STATUS_MAP);
        $this->mapColumnValues('assets', 'status', self::ASSET_STATUS_MAP);
        $this->mapColumnValues('assets', 'approval_status', self::APPROVAL_STATUS_MAP);
        $this->mapColumnValues('assets', 'condition', self::CONDITION_MAP);
        $this->mapColumnValues('assets', 'borrowing_type', self::BORROWING_TYPE_MAP);
        $this->mapColumnValues('assets', 'classification', self::CLASSIFICATION_MAP);
        $this->mapColumnValues('assets', 'burden', self::BURDEN_MAP);

        $this->mapColumnValues('asset_deletion_approvals', 'proposed_condition', self::CONDITION_MAP);
        $this->mapColumnValues('asset_deletion_approvals', 'previous_condition', self::CONDITION_MAP);
        $this->mapColumnValues('asset_deletion_approvals', 'previous_status', self::ASSET_STATUS_MAP);

        $this->mapColumnValues('asset_lifecycles', 'action_type', self::LIFECYCLE_ACTION_MAP);
        $this->mapColumnValues('asset_lifecycles', 'status', self::ASSET_STATUS_MAP);
        $this->mapColumnValues('asset_lifecycles', 'condition', self::CONDITION_MAP);

        $this->mapColumnValues('asset_maintenances', 'type', self::MAINTENANCE_TYPE_MAP);
        $this->mapColumnValues('asset_maintenances', 'source', self::MAINTENANCE_SOURCE_MAP);

        $this->mapColumnValues('asset_opnames', 'expected_status', self::ASSET_STATUS_MAP);
        $this->mapColumnValues('asset_opnames', 'observed_status', self::ASSET_STATUS_MAP);
        $this->mapColumnValues('asset_opnames', 'expected_condition', self::CONDITION_MAP);
        $this->mapColumnValues('asset_opnames', 'observed_condition', self::CONDITION_MAP);

        $this->mapColumnValues('requests', 'status', self::REQUEST_STATUS_MAP);
        $this->mapColumnValues('request_status_logs', 'status_from', self::REQUEST_STATUS_MAP);
        $this->mapColumnValues('request_status_logs', 'status_to', self::REQUEST_STATUS_MAP);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->mapColumnValues('lots', 'entry_type', array_flip(self::ENTRY_TYPE_MAP));
        $this->mapColumnValues('lots', 'burden', array_flip(self::BURDEN_MAP));

        $this->mapColumnValues('assets', 'active_status', array_flip(self::ACTIVE_STATUS_MAP));
        $this->mapColumnValues('assets', 'status', array_flip(self::ASSET_STATUS_MAP));
        $this->mapColumnValues('assets', 'approval_status', array_flip(self::APPROVAL_STATUS_MAP));
        $this->mapColumnValues('assets', 'condition', array_flip(self::CONDITION_MAP));
        $this->mapColumnValues('assets', 'borrowing_type', array_flip(self::BORROWING_TYPE_MAP));
        $this->mapColumnValues('assets', 'classification', array_flip(self::CLASSIFICATION_MAP));
        $this->mapColumnValues('assets', 'burden', array_flip(self::BURDEN_MAP));

        $this->mapColumnValues('asset_deletion_approvals', 'proposed_condition', array_flip(self::CONDITION_MAP));
        $this->mapColumnValues('asset_deletion_approvals', 'previous_condition', array_flip(self::CONDITION_MAP));
        $this->mapColumnValues('asset_deletion_approvals', 'previous_status', array_flip(self::ASSET_STATUS_MAP));

        $this->mapColumnValues('asset_lifecycles', 'action_type', array_flip(self::LIFECYCLE_ACTION_MAP));
        $this->mapColumnValues('asset_lifecycles', 'status', array_flip(self::ASSET_STATUS_MAP));
        $this->mapColumnValues('asset_lifecycles', 'condition', array_flip(self::CONDITION_MAP));

        $this->mapColumnValues('asset_maintenances', 'type', array_flip(self::MAINTENANCE_TYPE_MAP));
        $this->mapColumnValues('asset_maintenances', 'source', array_flip(self::MAINTENANCE_SOURCE_MAP));

        $this->mapColumnValues('asset_opnames', 'expected_status', array_flip(self::ASSET_STATUS_MAP));
        $this->mapColumnValues('asset_opnames', 'observed_status', array_flip(self::ASSET_STATUS_MAP));
        $this->mapColumnValues('asset_opnames', 'expected_condition', array_flip(self::CONDITION_MAP));
        $this->mapColumnValues('asset_opnames', 'observed_condition', array_flip(self::CONDITION_MAP));

        $this->mapColumnValues('requests', 'status', array_flip(self::REQUEST_STATUS_MAP));
        $this->mapColumnValues('request_status_logs', 'status_from', array_flip(self::REQUEST_STATUS_MAP));
        $this->mapColumnValues('request_status_logs', 'status_to', array_flip(self::REQUEST_STATUS_MAP));

        $this->updateColumnDefaults(false);
    }

    /**
     * Map column values according to the provided lookup array.
     *
     * @param array<string, string> $map
     */
    private function mapColumnValues(string $table, string $column, array $map): void
    {
        if (!Schema::hasTable($table) || !Schema::hasColumn($table, $column)) {
            return;
        }

        foreach ($map as $from => $to) {
            DB::table($table)
                ->where($column, $from)
                ->update([$column => $to]);
        }
    }

    /**
     * Update column default constraints safely across SQL Server and other drivers.
     */
    private function updateColumnDefaults(bool $toSnakeCase): void
    {
        $targets = [
            ['lots', 'entry_type', 50, false, $toSnakeCase ? 'procurement' : 'Procurement'],
            ['assets', 'active_status', 50, false, $toSnakeCase ? 'belum_aktif' : 'Belum Aktif'],
            ['assets', 'status', 50, false, $toSnakeCase ? 'belum_diverifikasi' : 'Belum Diverifikasi'],
            ['assets', 'borrowing_type', 2, false, $toSnakeCase ? 'lt' : 'LT'],
            ['assets', 'classification', 255, false, $toSnakeCase ? 'aset' : 'Aset'],
            ['assets', 'burden', 20, true, $toSnakeCase ? 'corporate' : 'Corporate'],
        ];

        $isSqlSrv = DB::getDriverName() === 'sqlsrv';

        foreach ($targets as [$table, $column, $length, $nullable, $default]) {
            if (!Schema::hasTable($table) || !Schema::hasColumn($table, $column)) {
                continue;
            }

            if ($isSqlSrv) {
                $this->dropSqlSrvDefaultConstraint($table, $column);
                $escaped = str_replace("'", "''", $default);
                DB::statement("ALTER TABLE [{$table}] ADD DEFAULT '{$escaped}' FOR [{$column}]");
            } else {
                Schema::table($table, function (Blueprint $blueprint) use ($column, $length, $nullable, $default) {
                    $col = $blueprint->string($column, $length)->default($default);
                    if ($nullable) {
                        $col->nullable();
                    }
                    $col->change();
                });
            }
        }
    }

    /**
     * Drop any existing SQL Server default constraint on a given table column.
     */
    private function dropSqlSrvDefaultConstraint(string $table, string $column): void
    {
        $row = DB::selectOne(
            "SELECT dc.name
             FROM sys.default_constraints dc
             INNER JOIN sys.columns c
                 ON c.object_id = dc.parent_object_id
                 AND c.column_id = dc.parent_column_id
             WHERE dc.parent_object_id = OBJECT_ID(?)
               AND c.name = ?",
            [$table, $column]
        );

        if ($row && !empty($row->name)) {
            DB::statement("ALTER TABLE [{$table}] DROP CONSTRAINT [{$row->name}]");
        }
    }
};
