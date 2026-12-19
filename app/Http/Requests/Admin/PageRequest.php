<?php

namespace App\Http\Requests\Admin;

use App\Models\Page;
use App\Services\NavigationService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PageRequest extends FormRequest
{
    public function authorize(): bool
    {
        $page = $this->route('page');

        return $page ? $this->user()->can('update', $page) : $this->user()->can('create', Page::class);
    }

    public function rules(): array
    {
        return [
            'section' => ['required', Rule::in(array_keys(NavigationService::sections()))],
            'title' => ['required', 'string', 'max:200'],
            'slug' => [
                'nullable', 'alpha_dash', 'max:180',
                Rule::unique('pages')->where('section', $this->input('section'))->ignore($this->route('page')),
            ],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['section' => 'grup menu', 'title' => 'judul', 'content' => 'isi'];
    }
}
