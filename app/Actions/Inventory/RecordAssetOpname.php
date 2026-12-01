<?php

namespace App\Actions\Inventory;

use App\Models\Inventory\Asset;
use App\Models\Inventory\AssetLifecycle;
use App\Models\Inventory\AssetOpname;
use App\Models\Master\Location;
use App\Models\Request\RequestFulfillment;
use App\Models\Request\RequestReturn;
use App\Models\Request\RequestStatusLog;
use App\Models\User;
use App\Services\ImageUploadService;
use App\Services\NotificationService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/**
 * Records per-asset Stock Opname verification, applying immediate physical updates,
 * handling low-risk LT transfers or unrecorded returns directly, and gating high-risk
 * or unrecorded assignments cleanly.
 */
class RecordAssetOpname
{
    public const ALLOWED_CONDITIONS = [
        'Bagus',
        'Rusak',
        'Ditandai Rusak Total',
    ];

    public const DISALLOWED_ASSET_STATUSES = [
        'Belum Diverifikasi',
        'Verifikasi Ditolak',
        'Lisensi Kedaluwarsa',
        'Dihapus',
    ];

    public function __construct(
        protected ExecuteOpnameAssignmentTransfer $transferAction,
        protected NotificationService $notificationService
    ) {}

    /**
     * Execute an Asset Opname verification from the scan workflow.
     *
     * @param array<string, mixed> $data
     * @throws ValidationException
     */
    public function execute(Asset $asset, array $data, User $auditor): AssetOpname
    {
        $notifyDirectOpname = null;

        $opname = DB::transaction(function () use ($asset, $data, $auditor, &$notifyDirectOpname) {
            $now = now();
            $lockedAsset = Asset::with(['lot.model.type.category', 'location.parent.parent', 'locationPic'])
                ->where('id', $asset->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->guardOpnameEligibility($lockedAsset);

            $expectedStatus = $lockedAsset->status;
            $expectedLocationId = $lockedAsset->location_id !== null ? (int) $lockedAsset->location_id : null;
            $expectedCondition = $lockedAsset->condition;
            $expectedSerial = ($lockedAsset->serial_number !== null && $lockedAsset->serial_number !== '')
                ? (string) $lockedAsset->serial_number
                : null;
            $expectedHolderId = $this->resolveExpectedHolderId($lockedAsset);

            $observedLocationId = array_key_exists('location_id', $data) && $data['location_id'] !== null && $data['location_id'] !== ''
                ? (int) $data['location_id']
                : $expectedLocationId;
            $observedCondition = array_key_exists('condition', $data) && $data['condition'] !== null
                ? (string) $data['condition']
                : $expectedCondition;
            $observedSerial = array_key_exists('serial_number', $data)
                ? (($data['serial_number'] !== null && $data['serial_number'] !== '') ? (string) $data['serial_number'] : null)
                : $expectedSerial;

            if ($observedCondition !== null && !in_array($observedCondition, self::ALLOWED_CONDITIONS, true)) {
                throw ValidationException::withMessages([
                    'condition' => ['Kondisi tersebut harus diajukan melalui persetujuan penghapusan aset.'],
                ]);
            }

            $assignmentAction = (string) ($data['assignment_action'] ?? 'match');

            // Inherit desktop Edit Asset restriction: location cannot be edited while assigned to a location
            // unless the assignment is returned to storage or transferred to another location.
            if ($expectedStatus === 'Di-assign (LT)'
                && $lockedAsset->is_assigned_to_location
                && in_array($assignmentAction, ['match', 'location_pic_update'], true)
            ) {
                $observedLocationId = $expectedLocationId;
            }

            $extraPhysical = $this->extractAdditionalPhysicalAttributes($lockedAsset, $data, $expectedStatus, $now);

            $changedLabels = $this->collectChangedLabels(
                $observedCondition !== $expectedCondition,
                $observedLocationId !== $expectedLocationId,
                $observedSerial !== $expectedSerial,
                $extraPhysical['labels']
            );

            $physicalChanged = !empty($changedLabels);

            $note = isset($data['note']) && trim((string) $data['note']) !== ''
                ? trim((string) $data['note'])
                : null;

            // Short-term & rental borrowings never allow holder/assignment edits during Opname
            if (in_array($expectedStatus, ['Dipinjam (ST)', 'Dipinjam (sewa)'], true)) {
                if ($assignmentAction !== 'match') {
                    throw ValidationException::withMessages([
                        'assignment_action' => ['Aset berstatus Dipinjam (ST/Sewa) tidak dapat diubah peminjamnya melalui Opname.'],
                    ]);
                }

                return $this->finalizeSimpleOpname(
                    $lockedAsset,
                    $auditor,
                    $observedLocationId,
                    $observedCondition,
                    $observedSerial,
                    $extraPhysical['attributes'],
                    $changedLabels,
                    $physicalChanged,
                    $expectedStatus,
                    $expectedHolderId,
                    $expectedLocationId,
                    $expectedCondition,
                    $note,
                    $now
                );
            }

            // Tersedia branch
            if ($expectedStatus === 'Tersedia') {
                if ($assignmentAction === 'match') {
                    return $this->finalizeSimpleOpname(
                        $lockedAsset,
                        $auditor,
                        $observedLocationId,
                        $observedCondition,
                        $observedSerial,
                        $extraPhysical['attributes'],
                        $changedLabels,
                        $physicalChanged,
                        $expectedStatus,
                        null,
                        $expectedLocationId,
                        $expectedCondition,
                        $note,
                        $now
                    );
                }

                if ($assignmentAction === 'invalid_assignment') {
                    return $this->handleInvalidAssignment(
                        $lockedAsset,
                        $auditor,
                        $data,
                        $observedLocationId,
                        $observedCondition,
                        $observedSerial,
                        $extraPhysical['attributes'],
                        $changedLabels,
                        $expectedLocationId,
                        $expectedCondition,
                        $note,
                        $now
                    );
                }

                if ($assignmentAction === 'assign_to_location') {
                    return $this->handleAssignToLocationFromAvailable(
                        $lockedAsset,
                        $auditor,
                        $data,
                        $observedLocationId,
                        $observedCondition,
                        $observedSerial,
                        $extraPhysical['attributes'],
                        $changedLabels,
                        $expectedLocationId,
                        $expectedCondition,
                        $note,
                        $now
                    );
                }

                throw ValidationException::withMessages([
                    'assignment_action' => ['Aksi assignment tidak valid untuk aset berstatus Tersedia.'],
                ]);
            }

            // Already flagged Invalid Assignment: allow physical check only until resolved in Follow-Up List
            if ($expectedStatus === Asset::STATUS_INVALID_ASSIGNMENT) {
                if ($assignmentAction !== 'match') {
                    throw ValidationException::withMessages([
                        'assignment_action' => ['Selesaikan status Assignment Tak Valid melalui Daftar Tindak Lanjut Opname.'],
                    ]);
                }

                return $this->finalizeSimpleOpname(
                    $lockedAsset,
                    $auditor,
                    $observedLocationId,
                    $observedCondition,
                    $observedSerial,
                    $extraPhysical['attributes'],
                    $changedLabels,
                    $physicalChanged,
                    $expectedStatus,
                    $expectedHolderId,
                    $expectedLocationId,
                    $expectedCondition,
                    $note,
                    $now
                );
            }

            // Location + PIC assignment (directly editable)
            if ($expectedStatus === 'Di-assign (LT)' && $lockedAsset->is_assigned_to_location) {
                return $this->handleLocationAssignmentOpname(
                    $lockedAsset,
                    $auditor,
                    $data,
                    $assignmentAction,
                    $observedLocationId,
                    $observedCondition,
                    $observedSerial,
                    $extraPhysical['attributes'],
                    $changedLabels,
                    $physicalChanged,
                    $expectedHolderId,
                    $expectedLocationId,
                    $expectedCondition,
                    $note,
                    $now
                );
            }

            // Request-based Di-assign (LT)
            if ($expectedStatus === 'Di-assign (LT)') {
                if ($assignmentAction === 'match') {
                    return $this->finalizeSimpleOpname(
                        $lockedAsset,
                        $auditor,
                        $observedLocationId,
                        $observedCondition,
                        $observedSerial,
                        $extraPhysical['attributes'],
                        $changedLabels,
                        $physicalChanged,
                        $expectedStatus,
                        $expectedHolderId,
                        $expectedLocationId,
                        $expectedCondition,
                        $note,
                        $now
                    );
                }

                if ($assignmentAction === 'unrecorded_return') {
                    return $this->handleUnrecordedReturn(
                        $lockedAsset,
                        $auditor,
                        $observedLocationId,
                        $observedCondition,
                        $observedSerial,
                        $extraPhysical['attributes'],
                        $changedLabels,
                        $expectedHolderId,
                        $expectedLocationId,
                        $expectedCondition,
                        $note,
                        $now
                    );
                }

                if ($assignmentAction === 'transfer_to_location') {
                    return $this->handleTransferToLocationFromUser(
                        $lockedAsset,
                        $auditor,
                        $data,
                        $observedLocationId,
                        $observedCondition,
                        $observedSerial,
                        $extraPhysical['attributes'],
                        $changedLabels,
                        $expectedHolderId,
                        $expectedLocationId,
                        $expectedCondition,
                        $note,
                        $now
                    );
                }

                if ($assignmentAction === 'transfer') {
                    $directOpname = $this->handleLtTransfer(
                        $lockedAsset,
                        $auditor,
                        $data,
                        $observedLocationId,
                        $observedCondition,
                        $observedSerial,
                        $extraPhysical['attributes'],
                        $changedLabels,
                        $expectedHolderId,
                        $expectedLocationId,
                        $expectedCondition,
                        $note,
                        $now
                    );

                    $notifyDirectOpname = $directOpname;

                    return $directOpname;
                }
            }

            throw ValidationException::withMessages([
                'assignment_action' => ['Aksi opname tidak didukung untuk status aset saat ini.'],
            ]);
        });

        if ($notifyDirectOpname) {
            $this->notificationService->notifyOpnameDirectTransfer($notifyDirectOpname);
        }

        return $opname;
    }

    private function guardOpnameEligibility(Asset $asset): void
    {
        if ($asset->is_software) {
            throw ValidationException::withMessages([
                'asset_id' => ['Aset kategori Software tidak menggunakan Stock Opname fisik.'],
            ]);
        }

        if (in_array($asset->active_status, ['Tidak Aktif', 'Belum Aktif'], true)
            || in_array($asset->status, self::DISALLOWED_ASSET_STATUSES, true)
            || !empty($asset->approval_status)
        ) {
            throw ValidationException::withMessages([
                'asset_id' => ['Aset sedang tidak aktif, belum diverifikasi, atau menunggu persetujuan.'],
            ]);
        }
    }

    private function resolveExpectedHolderId(Asset $asset): ?int
    {
        if ($asset->status === 'Di-assign (LT)') {
            if ($asset->is_assigned_to_location) {
                return $asset->location_pic_id;
            }

            return $asset->active_borrowing['user_id'] ?? null;
        }

        if (in_array($asset->status, ['Dipinjam (ST)', 'Dipinjam (sewa)'], true)) {
            return $asset->active_borrowing['user_id'] ?? null;
        }

        return null;
    }

    /**
     * Extract merged Edit-tab physical & additional detail updates, enforcing desktop restrictions.
     *
     * @return array{attributes: array<string, mixed>, labels: array<string, bool>}
     */
    private function extractAdditionalPhysicalAttributes(
        Asset $asset,
        array $data,
        string $expectedStatus,
        \Carbon\CarbonInterface $now
    ): array {
        $attributes = [];
        $labels = [];

        if (array_key_exists('qc_pass', $data) && $data['qc_pass'] !== null && $data['qc_pass'] !== '') {
            $newQc = filter_var($data['qc_pass'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($newQc !== null) {
                $attributes['qc_pass'] = $newQc;
                $attributes['last_qc'] = $now;
                $labels['quality control'] = true;
            }
        }

        if (!empty($data['delete_image'])) {
            $this->deleteUnsharedAssetImage($asset);
            $attributes['image_url'] = null;
            if ($asset->image_url !== null) {
                $labels['foto'] = true;
            }
        } elseif (isset($data['image_url']) && $data['image_url'] instanceof UploadedFile) {
            $this->deleteUnsharedAssetImage($asset);
            $attributes['image_url'] = app(ImageUploadService::class)->storeAsWebp($data['image_url'], 'inventory');
            $labels['foto'] = true;
        }

        if (array_key_exists('specification', $data)) {
            $spec = ($data['specification'] !== null && $data['specification'] !== '') ? (string) $data['specification'] : null;
            if ($spec !== $asset->specification) {
                $attributes['specification'] = $spec;
                $labels['spesifikasi'] = true;
            }
        }

        if (array_key_exists('borrowing_type', $data) && $data['borrowing_type'] !== null && $data['borrowing_type'] !== '') {
            $newBorrowingType = (string) $data['borrowing_type'];
            $isBorrowedOrAssigned = in_array($expectedStatus, ['Dipinjam (ST)', 'Dipinjam (sewa)', 'Di-assign (LT)'], true);
            if ($isBorrowedOrAssigned && $newBorrowingType !== $asset->borrowing_type) {
                throw ValidationException::withMessages([
                    'borrowing_type' => ['Tipe peminjaman tidak dapat diubah saat aset sedang dipinjam atau di-assign.'],
                ]);
            }
            if ($newBorrowingType !== $asset->borrowing_type) {
                $attributes['borrowing_type'] = $newBorrowingType;
                $labels['tipe peminjaman'] = true;
            }
        }

        if (array_key_exists('price', $data)) {
            $newPrice = ($data['price'] !== null && $data['price'] !== '') ? (float) $data['price'] : null;
            $oldPrice = $asset->price !== null ? (float) $asset->price : null;
            if ($newPrice !== $oldPrice) {
                $attributes['price'] = $newPrice;
                $labels['harga satuan'] = true;
            }
        }

        if (array_key_exists('classification', $data) && $data['classification'] !== null && $data['classification'] !== '') {
            $newClass = (string) $data['classification'];
            if ($newClass !== $asset->classification) {
                $attributes['classification'] = $newClass;
                $labels['klasifikasi'] = true;
            }
        }

        if (array_key_exists('is_non_owned', $data) && $data['is_non_owned'] !== null && $data['is_non_owned'] !== '') {
            $newNonOwned = filter_var($data['is_non_owned'], FILTER_VALIDATE_BOOLEAN);
            if ($newNonOwned !== (bool) $asset->is_non_owned) {
                $attributes['is_non_owned'] = $newNonOwned;
                $labels['kepemilikan'] = true;
            }
        }

        if (array_key_exists('burden', $data) && $data['burden'] !== null && $data['burden'] !== '') {
            $newBurden = (string) $data['burden'];
            $newProjectId = $newBurden === 'Project' && !empty($data['project_id']) ? (int) $data['project_id'] : null;
            if ($newBurden !== $asset->burden || $newProjectId !== ($asset->project_id ? (int) $asset->project_id : null)) {
                $attributes['burden'] = $newBurden;
                $attributes['project_id'] = $newProjectId;
                $labels['pembebanan'] = true;
            }
        }

        if (array_key_exists('warranty_date', $data)) {
            $newWarranty = ($data['warranty_date'] !== null && $data['warranty_date'] !== '') ? (string) $data['warranty_date'] : null;
            $oldWarranty = $asset->warranty_date ? $asset->warranty_date->format('Y-m-d') : null;
            if ($newWarranty !== $oldWarranty) {
                $attributes['warranty_date'] = $newWarranty;
                $labels['tanggal akhir garansi'] = true;
            }
        }

        if (array_key_exists('vehicle_registration', $data)) {
            $newTnkb = ($data['vehicle_registration'] !== null && $data['vehicle_registration'] !== '') ? (string) $data['vehicle_registration'] : null;
            if ($newTnkb !== $asset->vehicle_registration) {
                $attributes['vehicle_registration'] = $newTnkb;
                $labels['TNKB'] = true;
            }
        }

        return ['attributes' => $attributes, 'labels' => $labels];
    }

    /**
     * Build ordered list of Indonesian field labels that changed during Opname.
     *
     * @param array<string, bool> $extraLabels
     * @return list<string>
     */
    private function collectChangedLabels(
        bool $conditionChanged,
        bool $locationChanged,
        bool $serialChanged,
        array $extraLabels
    ): array {
        $ordered = [];
        if ($conditionChanged) {
            $ordered[] = 'kondisi';
        }
        if (!empty($extraLabels['quality control'])) {
            $ordered[] = 'quality control';
        }
        if ($locationChanged) {
            $ordered[] = 'lokasi';
        }
        if (!empty($extraLabels['foto'])) {
            $ordered[] = 'foto';
        }
        if (!empty($extraLabels['TNKB'])) {
            $ordered[] = 'TNKB';
        }
        if (!empty($extraLabels['spesifikasi'])) {
            $ordered[] = 'spesifikasi';
        }
        if (!empty($extraLabels['tipe peminjaman'])) {
            $ordered[] = 'tipe peminjaman';
        }
        if (!empty($extraLabels['harga satuan'])) {
            $ordered[] = 'harga satuan';
        }
        if (!empty($extraLabels['klasifikasi'])) {
            $ordered[] = 'klasifikasi';
        }
        if (!empty($extraLabels['kepemilikan'])) {
            $ordered[] = 'kepemilikan';
        }
        if (!empty($extraLabels['pembebanan'])) {
            $ordered[] = 'pembebanan';
        }
        if ($serialChanged) {
            $ordered[] = 'nomor seri';
        }
        if (!empty($extraLabels['tanggal akhir garansi'])) {
            $ordered[] = 'tanggal akhir garansi';
        }

        return $ordered;
    }

    /**
     * Format standardized Opname lifecycle summary note.
     *
     * @param list<string> $changedLabels
     */
    private function buildOpnameLifecycleNote(array $changedLabels, bool $assignmentChanged = false): string
    {
        $parts = $changedLabels;
        if ($assignmentChanged) {
            $parts[] = 'assignment';
        }

        if (empty($parts)) {
            return 'Hasil opname: sesuai.';
        }

        return 'Hasil opname: perbedaan ' . implode(', ', $parts) . '.';
    }

    private function deleteUnsharedAssetImage(Asset $asset): void
    {
        if ($asset->image_url && Storage::disk('local')->exists($asset->image_url)) {
            $isShared = Asset::where('image_url', $asset->image_url)->where('id', '!=', $asset->id)->exists();
            if (!$isShared) {
                Storage::disk('local')->delete($asset->image_url);
            }
        }
    }

    private function resolveActiveLocationPic(array $data): User
    {
        $picId = isset($data['location_pic_id']) ? (int) $data['location_pic_id'] : 0;
        $picUser = $picId > 0 ? User::where('id', $picId)->where('active', 1)->first() : null;
        if (!$picUser) {
            throw ValidationException::withMessages([
                'location_pic_id' => ['Pilih PIC lokasi yang valid dan aktif.'],
            ]);
        }

        return $picUser;
    }

    private function applyPhysicalUpdates(
        Asset $asset,
        ?int $locationId,
        ?string $condition,
        ?string $serialNumber,
        array $extraAttributes = []
    ): void {
        $asset->update(array_merge([
            'location_id' => $locationId,
            'condition' => $condition,
            'serial_number' => $serialNumber,
        ], $extraAttributes));
    }

    private function finalizeSimpleOpname(
        Asset $asset,
        User $auditor,
        ?int $observedLocationId,
        ?string $observedCondition,
        ?string $observedSerial,
        array $extraAttributes,
        array $changedLabels,
        bool $physicalChanged,
        string $expectedStatus,
        ?int $expectedHolderId,
        ?int $expectedLocationId,
        ?string $expectedCondition,
        ?string $note,
        \Carbon\CarbonInterface $now
    ): AssetOpname {
        if ($physicalChanged) {
            $this->applyPhysicalUpdates($asset, $observedLocationId, $observedCondition, $observedSerial, $extraAttributes);
        }

        $outcome = $physicalChanged ? AssetOpname::OUTCOME_PHYSICAL_UPDATE : AssetOpname::OUTCOME_MATCH;

        $opname = AssetOpname::create([
            'asset_id' => $asset->id,
            'auditor_id' => $auditor->id,
            'outcome' => $outcome,
            'resolution_status' => AssetOpname::RESOLUTION_DONE,
            'expected_status' => $expectedStatus,
            'observed_status' => $expectedStatus,
            'expected_holder_id' => $expectedHolderId,
            'observed_holder_id' => $expectedHolderId,
            'expected_location_id' => $expectedLocationId,
            'observed_location_id' => $observedLocationId,
            'expected_condition' => $expectedCondition,
            'observed_condition' => $observedCondition,
            'note' => $note,
            'audited_at' => $now,
            'resolved_by' => $auditor->id,
            'resolved_at' => $now,
        ]);

        $this->appendLifecycle(
            $asset,
            'Stock Opname',
            $expectedStatus,
            $observedCondition,
            $observedLocationId,
            $auditor->id,
            $this->buildOpnameLifecycleNote($changedLabels, false),
            [
                'location_id' => $expectedLocationId,
                'condition' => $expectedCondition,
            ],
            [
                'location_id' => $observedLocationId,
                'condition' => $observedCondition,
                'opname_id' => $opname->id,
            ],
            $now
        );

        return $opname;
    }

    private function handleInvalidAssignment(
        Asset $asset,
        User $auditor,
        array $data,
        ?int $observedLocationId,
        ?string $observedCondition,
        ?string $observedSerial,
        array $extraAttributes,
        array $changedLabels,
        ?int $expectedLocationId,
        ?string $expectedCondition,
        ?string $note,
        \Carbon\CarbonInterface $now
    ): AssetOpname {
        $holderId = isset($data['observed_holder_id']) ? (int) $data['observed_holder_id'] : 0;
        $observedHolder = $holderId > 0 ? User::where('id', $holderId)->where('active', 1)->first() : null;

        if (!$observedHolder) {
            throw ValidationException::withMessages([
                'observed_holder_id' => ['Pilih karyawan aktif yang memegang aset ini.'],
            ]);
        }

        $this->applyPhysicalUpdates($asset, $observedLocationId, $observedCondition, $observedSerial, array_merge($extraAttributes, [
            'status' => Asset::STATUS_INVALID_ASSIGNMENT,
        ]));

        $opname = AssetOpname::create([
            'asset_id' => $asset->id,
            'auditor_id' => $auditor->id,
            'outcome' => AssetOpname::OUTCOME_INVALID_ASSIGNMENT,
            'resolution_status' => AssetOpname::RESOLUTION_FOLLOW_UP,
            'expected_status' => 'Tersedia',
            'observed_status' => Asset::STATUS_INVALID_ASSIGNMENT,
            'expected_holder_id' => null,
            'observed_holder_id' => $observedHolder->id,
            'expected_location_id' => $expectedLocationId,
            'observed_location_id' => $observedLocationId,
            'expected_condition' => $expectedCondition,
            'observed_condition' => $observedCondition,
            'note' => $note,
            'audited_at' => $now,
        ]);

        $holderName = trim((string) ($observedHolder->employee_name ?? $observedHolder->name ?? '-'));
        $holderNpk = trim((string) ($observedHolder->employee_id ?? ''));
        $holderLabel = $holderNpk !== '' ? "{$holderName} ({$holderNpk})" : $holderName;

        $this->appendLifecycle(
            $asset,
            'Assignment Tak Valid',
            Asset::STATUS_INVALID_ASSIGNMENT,
            $observedCondition,
            $observedLocationId,
            $auditor->id,
            "Assignment ke {$holderLabel} ditemukan tidak valid saat stock opname. Periksa dan tentukan apakah assignment akan disahkan atau dibatalkan.",
            ['status' => 'Tersedia'],
            [
                'status' => Asset::STATUS_INVALID_ASSIGNMENT,
                'observed_holder_id' => $observedHolder->id,
                'opname_id' => $opname->id,
            ],
            $now
        );

        $this->appendLifecycle(
            $asset,
            'Stock Opname',
            Asset::STATUS_INVALID_ASSIGNMENT,
            $observedCondition,
            $observedLocationId,
            $auditor->id,
            $this->buildOpnameLifecycleNote($changedLabels, true),
            ['status' => 'Tersedia'],
            [
                'status' => Asset::STATUS_INVALID_ASSIGNMENT,
                'observed_holder_id' => $observedHolder->id,
                'opname_id' => $opname->id,
            ],
            $now
        );

        return $opname;
    }

    private function handleAssignToLocationFromAvailable(
        Asset $asset,
        User $auditor,
        array $data,
        ?int $observedLocationId,
        ?string $observedCondition,
        ?string $observedSerial,
        array $extraAttributes,
        array $changedLabels,
        ?int $expectedLocationId,
        ?string $expectedCondition,
        ?string $note,
        \Carbon\CarbonInterface $now
    ): AssetOpname {
        $picUser = $this->resolveActiveLocationPic($data);

        $this->applyPhysicalUpdates($asset, $observedLocationId, $observedCondition, $observedSerial, array_merge($extraAttributes, [
            'status' => 'Di-assign (LT)',
            'is_assigned_to_location' => true,
            'location_pic_id' => $picUser->id,
        ]));

        $opname = AssetOpname::create([
            'asset_id' => $asset->id,
            'auditor_id' => $auditor->id,
            'outcome' => AssetOpname::OUTCOME_PHYSICAL_UPDATE,
            'resolution_status' => AssetOpname::RESOLUTION_DONE,
            'expected_status' => 'Tersedia',
            'observed_status' => 'Di-assign (LT)',
            'expected_holder_id' => null,
            'observed_holder_id' => $picUser->id,
            'expected_location_id' => $expectedLocationId,
            'observed_location_id' => $observedLocationId,
            'expected_condition' => $expectedCondition,
            'observed_condition' => $observedCondition,
            'note' => $note,
            'audited_at' => $now,
            'resolved_by' => $auditor->id,
            'resolved_at' => $now,
        ]);

        $this->appendLifecycle(
            $asset,
            'Stock Opname',
            'Di-assign (LT)',
            $observedCondition,
            $observedLocationId,
            $auditor->id,
            $this->buildOpnameLifecycleNote($changedLabels, true),
            ['status' => 'Tersedia', 'location_id' => $expectedLocationId],
            ['status' => 'Di-assign (LT)', 'is_assigned_to_location' => true, 'location_pic_id' => $picUser->id, 'location_id' => $observedLocationId, 'opname_id' => $opname->id],
            $now
        );

        return $opname;
    }

    private function handleLocationAssignmentOpname(
        Asset $asset,
        User $auditor,
        array $data,
        string $assignmentAction,
        ?int $observedLocationId,
        ?string $observedCondition,
        ?string $observedSerial,
        array $extraAttributes,
        array $changedLabels,
        bool $physicalChanged,
        ?int $expectedHolderId,
        ?int $expectedLocationId,
        ?string $expectedCondition,
        ?string $note,
        \Carbon\CarbonInterface $now
    ): AssetOpname {
        if ($assignmentAction === 'unrecorded_return') {
            $this->applyPhysicalUpdates($asset, $observedLocationId, $observedCondition, $observedSerial, array_merge($extraAttributes, [
                'is_assigned_to_location' => false,
                'location_pic_id' => null,
                'status' => 'Tersedia',
            ]));

            $opname = AssetOpname::create([
                'asset_id' => $asset->id,
                'auditor_id' => $auditor->id,
                'outcome' => AssetOpname::OUTCOME_UNRECORDED_RETURN,
                'resolution_status' => AssetOpname::RESOLUTION_DONE,
                'expected_status' => 'Di-assign (LT)',
                'observed_status' => 'Tersedia',
                'expected_holder_id' => $expectedHolderId,
                'observed_holder_id' => null,
                'expected_location_id' => $expectedLocationId,
                'observed_location_id' => $observedLocationId,
                'expected_condition' => $expectedCondition,
                'observed_condition' => $observedCondition,
                'note' => $note,
                'audited_at' => $now,
                'resolved_by' => $auditor->id,
                'resolved_at' => $now,
            ]);

            $this->appendLifecycle(
                $asset,
                'Stock Opname',
                'Tersedia',
                $observedCondition,
                $observedLocationId,
                $auditor->id,
                $this->buildOpnameLifecycleNote($changedLabels, true),
                ['status' => 'Di-assign (LT)', 'is_assigned_to_location' => true, 'location_id' => $expectedLocationId],
                ['status' => 'Tersedia', 'is_assigned_to_location' => false, 'location_id' => $observedLocationId, 'opname_id' => $opname->id],
                $now
            );

            return $opname;
        }

        if (in_array($assignmentAction, ['location_pic_update', 'transfer_to_another_location'], true)) {
            $picUser = $this->resolveActiveLocationPic($data);

            $this->applyPhysicalUpdates($asset, $observedLocationId, $observedCondition, $observedSerial, array_merge($extraAttributes, [
                'is_assigned_to_location' => true,
                'location_pic_id' => $picUser->id,
            ]));

            $opname = AssetOpname::create([
                'asset_id' => $asset->id,
                'auditor_id' => $auditor->id,
                'outcome' => AssetOpname::OUTCOME_PHYSICAL_UPDATE,
                'resolution_status' => AssetOpname::RESOLUTION_DONE,
                'expected_status' => 'Di-assign (LT)',
                'observed_status' => 'Di-assign (LT)',
                'expected_holder_id' => $expectedHolderId,
                'observed_holder_id' => $picUser->id,
                'expected_location_id' => $expectedLocationId,
                'observed_location_id' => $observedLocationId,
                'expected_condition' => $expectedCondition,
                'observed_condition' => $observedCondition,
                'note' => $note,
                'audited_at' => $now,
                'resolved_by' => $auditor->id,
                'resolved_at' => $now,
            ]);

            $this->appendLifecycle(
                $asset,
                'Stock Opname',
                'Di-assign (LT)',
                $observedCondition,
                $observedLocationId,
                $auditor->id,
                $this->buildOpnameLifecycleNote($changedLabels, true),
                ['location_id' => $expectedLocationId, 'location_pic_id' => $expectedHolderId],
                ['location_id' => $observedLocationId, 'location_pic_id' => $picUser->id, 'opname_id' => $opname->id],
                $now
            );

            return $opname;
        }

        return $this->finalizeSimpleOpname(
            $asset,
            $auditor,
            $observedLocationId,
            $observedCondition,
            $observedSerial,
            $extraAttributes,
            $changedLabels,
            $physicalChanged,
            'Di-assign (LT)',
            $expectedHolderId,
            $expectedLocationId,
            $expectedCondition,
            $note,
            $now
        );
    }

    /**
     * @return array{fulfillment: ?RequestFulfillment, request: ?\App\Models\Request\Request}
     */
    private function closeActiveLtFulfillment(
        Asset $asset,
        User $auditor,
        ?int $observedLocationId,
        \Carbon\CarbonInterface $now,
        string $statusLogNote
    ): array {
        $fulfillment = RequestFulfillment::with('requestItem.request.user')
            ->where('asset_id', $asset->id)
            ->active()
            ->lockForUpdate()
            ->latest('id')
            ->first();

        $location = $observedLocationId ? Location::with('parent.parent')->find($observedLocationId) : null;
        $locationName = $location?->full_name ?? $location?->name ?? '-';
        $req = $fulfillment?->requestItem?->request;

        if ($fulfillment && $req) {
            $return = RequestReturn::create([
                'request_id' => $req->id,
                'admin_id' => $auditor->id,
                'method' => 'opname',
                'scheduled_date' => null,
                'location' => $locationName,
                'proof_url' => null,
                'is_auto_set' => true,
                'completed_at' => $now,
            ]);

            $fulfillment->update(['return_id' => $return->id]);

            $itemIds = $req->items()->pluck('id');
            $remaining = RequestFulfillment::whereIn('request_item_id', $itemIds)
                ->active()
                ->exists();

            if (!$remaining && $req->status !== 'success') {
                $oldReqStatus = $req->status;
                $req->update(['status' => 'success']);

                RequestStatusLog::create([
                    'request_id' => $req->id,
                    'status_from' => $oldReqStatus,
                    'status_to' => 'success',
                    'changed_by' => $auditor->id,
                    'note' => $statusLogNote,
                    'created_at' => $now,
                ]);
            }
        }

        return ['fulfillment' => $fulfillment, 'request' => $req];
    }

    private function handleUnrecordedReturn(
        Asset $asset,
        User $auditor,
        ?int $observedLocationId,
        ?string $observedCondition,
        ?string $observedSerial,
        array $extraAttributes,
        array $changedLabels,
        ?int $expectedHolderId,
        ?int $expectedLocationId,
        ?string $expectedCondition,
        ?string $note,
        \Carbon\CarbonInterface $now
    ): AssetOpname {
        $closed = $this->closeActiveLtFulfillment(
            $asset,
            $auditor,
            $observedLocationId,
            $now,
            "Assignment dikembalikan ke gudang berdasarkan hasil Asset Opname oleh {$auditor->name}."
        );
        $fulfillment = $closed['fulfillment'];
        $req = $closed['request'];

        $this->applyPhysicalUpdates($asset, $observedLocationId, $observedCondition, $observedSerial, array_merge($extraAttributes, [
            'status' => 'Tersedia',
        ]));

        $opname = AssetOpname::create([
            'asset_id' => $asset->id,
            'auditor_id' => $auditor->id,
            'outcome' => AssetOpname::OUTCOME_UNRECORDED_RETURN,
            'resolution_status' => AssetOpname::RESOLUTION_DONE,
            'expected_status' => 'Di-assign (LT)',
            'observed_status' => 'Tersedia',
            'expected_holder_id' => $expectedHolderId,
            'observed_holder_id' => null,
            'expected_location_id' => $expectedLocationId,
            'observed_location_id' => $observedLocationId,
            'expected_condition' => $expectedCondition,
            'observed_condition' => $observedCondition,
            'from_fulfillment_id' => $fulfillment?->id,
            'note' => $note,
            'audited_at' => $now,
            'resolved_by' => $auditor->id,
            'resolved_at' => $now,
        ]);

        $this->appendLifecycle(
            $asset,
            'Stock Opname',
            'Tersedia',
            $observedCondition,
            $observedLocationId,
            $auditor->id,
            $this->buildOpnameLifecycleNote($changedLabels, true),
            ['status' => 'Di-assign (LT)', 'holder_id' => $expectedHolderId],
            ['status' => 'Tersedia', 'opname_id' => $opname->id],
            $now,
            $req?->id,
            $fulfillment?->id
        );

        return $opname;
    }

    private function handleTransferToLocationFromUser(
        Asset $asset,
        User $auditor,
        array $data,
        ?int $observedLocationId,
        ?string $observedCondition,
        ?string $observedSerial,
        array $extraAttributes,
        array $changedLabels,
        ?int $expectedHolderId,
        ?int $expectedLocationId,
        ?string $expectedCondition,
        ?string $note,
        \Carbon\CarbonInterface $now
    ): AssetOpname {
        $picUser = $this->resolveActiveLocationPic($data);
        $targetLocId = $observedLocationId ?? $asset->location_id;
        $targetLoc = $targetLocId ? Location::with('parent.parent')->find($targetLocId) : null;
        $locationName = $targetLoc?->full_name ?? $targetLoc?->name ?? '-';

        $closed = $this->closeActiveLtFulfillment(
            $asset,
            $auditor,
            $observedLocationId,
            $now,
            "Assignment karyawan dipindahkan ke Assignment Lokasi {$locationName} (PIC: {$picUser->name}) berdasarkan hasil Asset Opname oleh {$auditor->name}."
        );
        $fulfillment = $closed['fulfillment'];
        $req = $closed['request'];

        $this->applyPhysicalUpdates($asset, $observedLocationId, $observedCondition, $observedSerial, $extraAttributes);

        Asset::withoutEvents(function () use ($asset, $picUser) {
            $asset->update([
                'status' => 'Di-assign (LT)',
                'is_assigned_to_location' => true,
                'location_pic_id' => $picUser->id,
            ]);
        });

        $opname = AssetOpname::create([
            'asset_id' => $asset->id,
            'auditor_id' => $auditor->id,
            'outcome' => AssetOpname::OUTCOME_DIRECT_TRANSFER,
            'resolution_status' => AssetOpname::RESOLUTION_DONE,
            'expected_status' => 'Di-assign (LT)',
            'observed_status' => 'Di-assign (LT)',
            'expected_holder_id' => $expectedHolderId,
            'observed_holder_id' => $picUser->id,
            'expected_location_id' => $expectedLocationId,
            'observed_location_id' => $observedLocationId,
            'expected_condition' => $expectedCondition,
            'observed_condition' => $observedCondition,
            'from_fulfillment_id' => $fulfillment?->id,
            'note' => $note,
            'audited_at' => $now,
            'resolved_by' => $auditor->id,
            'resolved_at' => $now,
        ]);

        $picName = trim((string) ($picUser->employee_name ?? $picUser->name ?? '-'));
        $picNpk = trim((string) ($picUser->employee_id ?? ''));
        $picLabel = $picNpk !== '' ? "{$picName} ({$picNpk})" : $picName;

        $this->appendLifecycle(
            $asset,
            'Assignment',
            'Di-assign (LT)',
            $observedCondition,
            $observedLocationId,
            $auditor->id,
            "Transfer hasil Stock Opname dan di-assign ke lokasi {$locationName} dengan PIC {$picLabel}.",
            ['status' => 'Di-assign (LT)', 'holder_id' => $expectedHolderId, 'is_assigned_to_location' => false],
            ['status' => 'Di-assign (LT)', 'is_assigned_to_location' => true, 'location_pic_id' => $picUser->id, 'location_id' => $observedLocationId, 'opname_id' => $opname->id],
            $now,
            null,
            null
        );

        $this->appendLifecycle(
            $asset,
            'Stock Opname',
            'Di-assign (LT)',
            $observedCondition,
            $observedLocationId,
            $auditor->id,
            $this->buildOpnameLifecycleNote($changedLabels, true),
            ['status' => 'Di-assign (LT)', 'holder_id' => $expectedHolderId, 'is_assigned_to_location' => false],
            ['status' => 'Di-assign (LT)', 'is_assigned_to_location' => true, 'location_pic_id' => $picUser->id, 'opname_id' => $opname->id],
            $now,
            null,
            null
        );

        return $opname;
    }

    private function handleLtTransfer(
        Asset $asset,
        User $auditor,
        array $data,
        ?int $observedLocationId,
        ?string $observedCondition,
        ?string $observedSerial,
        array $extraAttributes,
        array $changedLabels,
        ?int $expectedHolderId,
        ?int $expectedLocationId,
        ?string $expectedCondition,
        ?string $note,
        \Carbon\CarbonInterface $now
    ): AssetOpname {
        $toUserId = isset($data['observed_holder_id']) ? (int) $data['observed_holder_id'] : 0;
        $toUser = $toUserId > 0 ? User::where('id', $toUserId)->where('active', 1)->first() : null;

        if (!$toUser) {
            throw ValidationException::withMessages([
                'observed_holder_id' => ['Pilih karyawan aktif yang saat ini memegang aset.'],
            ]);
        }

        if ($expectedHolderId && $toUser->id === $expectedHolderId) {
            throw ValidationException::withMessages([
                'observed_holder_id' => ['Pemegang fisik baru harus berbeda dari pemegang terdaftar saat ini.'],
            ]);
        }

        $fulfillment = RequestFulfillment::with('requestItem.request.user')
            ->where('asset_id', $asset->id)
            ->active()
            ->lockForUpdate()
            ->latest('id')
            ->first();

        $fromUser = $fulfillment?->requestItem?->request?->user
            ?? ($expectedHolderId ? User::find($expectedHolderId) : null);

        if (!$fulfillment || !$fromUser) {
            throw ValidationException::withMessages([
                'asset_id' => ['Data assignment aktif sebelumnya tidak ditemukan.'],
            ]);
        }

        // Apply any physical updates on the asset immediately
        $this->applyPhysicalUpdates($asset, $observedLocationId, $observedCondition, $observedSerial, $extraAttributes);

        $opname = AssetOpname::create([
            'asset_id' => $asset->id,
            'auditor_id' => $auditor->id,
            'outcome' => AssetOpname::OUTCOME_DIRECT_TRANSFER,
            'resolution_status' => AssetOpname::RESOLUTION_DONE,
            'expected_status' => 'Di-assign (LT)',
            'observed_status' => 'Di-assign (LT)',
            'expected_holder_id' => $fromUser->id,
            'observed_holder_id' => $toUser->id,
            'expected_location_id' => $expectedLocationId,
            'observed_location_id' => $observedLocationId,
            'expected_condition' => $expectedCondition,
            'observed_condition' => $observedCondition,
            'from_fulfillment_id' => $fulfillment->id,
            'note' => $note,
            'audited_at' => $now,
        ]);

        $newRequest = $this->transferAction->execute(
            $opname,
            $asset,
            $fromUser,
            $toUser,
            $auditor->id,
            null,
            $observedLocationId
        );

        $newFulfillment = RequestFulfillment::whereHas('requestItem', fn ($q) => $q->where('request_id', $newRequest->id))
            ->latest('id')
            ->first();

        $this->appendLifecycle(
            $asset,
            'Stock Opname',
            'Di-assign (LT)',
            $observedCondition ?? $asset->condition ?? 'Bagus',
            $observedLocationId ?? $asset->location_id,
            $auditor->id,
            $this->buildOpnameLifecycleNote($changedLabels, true),
            ['status' => 'Di-assign (LT)', 'holder_id' => $fromUser->id],
            ['status' => 'Di-assign (LT)', 'holder_id' => $toUser->id, 'request_id' => $newRequest->id, 'opname_id' => $opname->id],
            $now,
            $newRequest->id,
            $newFulfillment?->id
        );

        return $opname->fresh();
    }

    private function appendLifecycle(
        Asset $asset,
        string $actionType,
        string $status,
        ?string $condition,
        ?int $locationId,
        int $actorId,
        string $note,
        array $previousState,
        array $newState,
        \Carbon\CarbonInterface $now,
        ?int $requestId = null,
        ?int $fulfillmentId = null
    ): void {
        AssetLifecycle::where('asset_id', $asset->id)
            ->whereNull('end_date')
            ->update(['end_date' => $now]);

        AssetLifecycle::create([
            'asset_id' => $asset->id,
            'request_id' => $requestId,
            'fulfillment_id' => $fulfillmentId,
            'action_type' => $actionType,
            'status' => $status,
            'condition' => $condition,
            'location_id' => $locationId,
            'start_date' => $now,
            'end_date' => null,
            'actor_id' => $actorId,
            'note' => $note,
            'previous_state' => $previousState,
            'new_state' => $newState,
        ]);
    }
}
