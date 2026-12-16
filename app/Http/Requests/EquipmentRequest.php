<?php

namespace App\Http\Requests;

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

    public function rules(): array
    {
        return [
            // ignore() membuat kode milik data yang sedang diubah tidak dianggap duplikat
            'code' => ['required', 'string', 'max:30', Rule::unique('equipment')->ignore($this->route('equipment'))],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'max' => ':Attribute maksimal :max karakter.',
            'exists' => ':Attribute tidak valid.',
            'code.unique' => 'Kode ini sudah dipakai peralatan lain.',
        ];
    }

    public function attributes(): array
    {
        return ['code' => 'kode', 'name' => 'nama', 'category_id' => 'kategori', 'is_active' => 'status'];
    }
}
