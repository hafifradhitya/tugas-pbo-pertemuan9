<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEquipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('code')) {
            $this->merge([
                'code' => strtoupper(trim((string) $this->input('code'))),
            ]);
        }
    }

    public function rules(): array
    {
        // Parameter route berisi model hasil route model binding atau ID mentah.
        $equipment = $this->route('equipment');
        $equipmentId = is_object($equipment) ? $equipment->id : $equipment;

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('equipments', 'code')->ignore($equipmentId),
            ],
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:255'],
            'condition' => ['required', 'in:baik,perlu servis,rusak'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori peralatan wajib dipilih.',
            'category_id.integer' => 'Kategori peralatan tidak valid.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan di database.',
            'code.required' => 'Kode alat wajib diisi.',
            'code.max' => 'Kode alat maksimal 255 karakter.',
            'code.unique' => 'Kode alat sudah digunakan peralatan lain.',
            'name.required' => 'Nama peralatan wajib diisi.',
            'name.max' => 'Nama peralatan maksimal 255 karakter.',
            'brand.max' => 'Merek maksimal 255 karakter.',
            'condition.required' => 'Kondisi peralatan wajib dipilih.',
            'condition.in' => 'Kondisi harus bernilai baik, perlu servis, atau rusak.',
        ];
    }
}
