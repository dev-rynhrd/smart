<?php

namespace App\Http\Requests\Smart;

use App\Models\Master\Location;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates per-asset Stock Opname submissions from the QR scan Opname tab.
 */
class StoreAssetOpnameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) ($this->user()?->hasPermission('inventory.opname.perform'));
    }

    public function rules(): array
    {
        return [
            'asset_id' => ['required', 'integer', 'exists:assets,id'],
            'location_id' => [
                'nullable',
                'integer',
                function ($attribute, $value, $fail) {
                    if ($value !== null && !Location::query()->toBase()->where('id', $value)->where('is_active', true)->exists()) {
                        $fail('Lokasi yang dipilih tidak valid atau sudah tidak aktif.');
                    }
                },
            ],
            'condition' => ['required', 'string', 'in:Bagus,Rusak,Ditandai Rusak Total'],
            'qc_pass' => ['nullable', 'boolean'],
            'image_url' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:1024'],
            'delete_image' => ['nullable', 'boolean'],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'specification' => ['nullable', 'string', 'max:255'],
            'borrowing_type' => ['nullable', 'string', 'in:LT,ST'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'classification' => ['nullable', 'string', 'in:Aset,Inventaris'],
            'is_non_owned' => ['nullable', 'boolean'],
            'burden' => ['nullable', 'string', 'in:Corporate,Project'],
            'project_id' => ['nullable', 'integer', 'required_if:burden,Project'],
            'warranty_date' => ['nullable', 'date'],
            'vehicle_registration' => ['nullable', 'string', 'max:15'],
            'assignment_action' => [
                'required',
                'string',
                'in:match,unrecorded_return,invalid_assignment,transfer,location_pic_update,assign_to_location,transfer_to_location,transfer_to_another_location',
            ],
            'observed_holder_id' => [
                'nullable',
                'required_if:assignment_action,invalid_assignment,transfer',
                'integer',
                function ($attribute, $value, $fail) {
                    if ($value !== null && !User::query()->toBase()->where('id', $value)->where('active', 1)->exists()) {
                        $fail('Karyawan yang dipilih tidak valid atau sudah tidak aktif.');
                    }
                },
            ],
            'location_pic_id' => [
                'nullable',
                'required_if:assignment_action,location_pic_update,assign_to_location,transfer_to_location,transfer_to_another_location',
                'integer',
                function ($attribute, $value, $fail) {
                    if ($value !== null && !User::query()->toBase()->where('id', $value)->where('active', 1)->exists()) {
                        $fail('PIC lokasi yang dipilih tidak valid atau sudah tidak aktif.');
                    }
                },
            ],
            'note' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
