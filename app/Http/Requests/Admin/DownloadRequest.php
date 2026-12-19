<?php

namespace App\Http\Requests\Admin;

use App\Models\Download;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DownloadRequest extends FormRequest
{
    public function authorize(): bool
    {
        $item = $this->route('download');

        return $item ? $this->user()->can('update', $item) : $this->user()->can('create', Download::class);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'alpha_dash', 'max:180', Rule::unique('downloads')->ignore($this->route('download'))],
            'category' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:1000'],
            'file' => [
                $this->route('download') ? 'nullable' : 'required',
                'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,jpg,jpeg,png', 'max:20480',
            ],
            'is_published' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['title' => 'judul', 'file' => 'berkas', 'category' => 'kategori'];
    }
}
