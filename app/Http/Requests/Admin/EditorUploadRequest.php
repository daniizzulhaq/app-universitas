<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class EditorUploadRequest extends FormRequest
{
    public function rules(): array
    {
        return ['file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096']];
    }
}
