<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSubTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul_subtask' => ['nullable', 'string', 'max:255'],
            'is_selesai' => ['nullable', 'boolean'],
        ];
    }
}
