<?php

namespace App\Http\Requests\Admin;

use App\Models\Announcement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        $item = $this->route('announcement');

        return $item ? $this->user()->can('update', $item) : $this->user()->can('create', Announcement::class);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'alpha_dash', 'max:180', Rule::unique('announcements')->ignore($this->route('announcement'))],
            'content' => ['required', 'string'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,zip', 'max:10240'],
            'published_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
            'is_important' => ['boolean'],
            'is_published' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['title' => 'judul', 'content' => 'isi', 'attachment' => 'lampiran', 'expires_at' => 'berlaku sampai'];
    }
}
