<?php

namespace App\Http\Requests;

use App\Models\Equipment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EquipmentRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('code'))) {
            $this->merge(['code' => Str::upper($this->input('code'))]);
        }
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            // ignore() membuat kode milik data yang sedang diubah tidak dianggap duplikat
            'code' => ['required', 'string', 'max:30', Rule::unique(Equipment::class, 'code')->ignore($this->route('equipment'))],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'max' => ':Attribute maksimal :max karakter.',
            'exists' => ':Attribute tidak valid.',
            'code.unique' => 'Kode ini sudah dipakai peralatan lain.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['code' => 'kode', 'name' => 'nama', 'category_id' => 'kategori', 'is_active' => 'status'];
    }
}
