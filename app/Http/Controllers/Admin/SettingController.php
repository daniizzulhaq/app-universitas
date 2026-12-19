<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SyncsUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SettingController extends Controller
{
    use SyncsUploads;

    public function __construct(private readonly SettingService $settings) {}

    public function edit(string $group = 'identitas'): View
    {
        Gate::authorize('manage-settings');
        abort_unless(config("settings.groups.{$group}"), 404);

        return view('admin.settings.edit', [
            'groups' => config('settings.groups'),
            'activeGroup' => $group,
            'values' => $this->settings->stored(),
        ]);
    }

    public function update(SettingRequest $request, string $group): RedirectResponse
    {
        abort_unless(config("settings.groups.{$group}"), 404);

        $stored = $this->settings->stored();
        $values = [];

        foreach ($request->fields() as $key => $field) {
            $values[$key] = match ($field['type']) {
                'image' => $this->syncUpload($request, $key, 'settings', $stored[$key] ?? null),
                'toggle' => $request->boolean($key) ? '1' : '0',
                'maps' => SettingService::extractMapsUrl($request->input($key)),
                default => $request->input($key),
            };
        }

        $this->settings->setMany($values);

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
