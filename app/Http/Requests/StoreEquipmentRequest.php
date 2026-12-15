<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEquipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Sementara true sebelum modul Authentication Minggu ke-11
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
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'code' => ['required', 'string', 'max:255', 'unique:equipments,code'],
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
            'code.unique' => 'Kode alat sudah terdaftar. Gunakan kode lain.',
            'name.required' => 'Nama peralatan wajib diisi.',
            'name.max' => 'Nama peralatan maksimal 255 karakter.',
            'brand.max' => 'Merek maksimal 255 karakter.',
            'condition.required' => 'Kondisi peralatan wajib dipilih.',
            'condition.in' => 'Kondisi harus bernilai baik, perlu servis, atau rusak.',
        ];
    }
}
