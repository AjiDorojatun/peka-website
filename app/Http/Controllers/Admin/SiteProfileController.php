<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteProfileController extends Controller
{
    public function index(): View
    {
        $profiles = SiteProfile::orderBy('sort_order')->get();

        return view('admin.profiles.index', compact('profiles'));
    }

    public function edit(SiteProfile $siteProfile): View
    {
        return view('admin.profiles.edit', compact('siteProfile'));
    }

    public function update(Request $request, SiteProfile $siteProfile): RedirectResponse
    {
        $validated = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'items_text' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $items = $siteProfile->items;
        if (array_key_exists('items_text', $validated)) {
            $raw = trim((string) $validated['items_text']);
            if ($raw === '') {
                $items = null;
            } else {
                $lines = collect(preg_split('/\r\n|\r|\n/', $raw))
                    ->map(fn ($line) => trim($line))
                    ->filter()
                    ->values();

                // Support "Label: Value" format when original items were key-value objects
                $isKeyValue = is_array($siteProfile->items) && isset($siteProfile->items[0]) && is_array($siteProfile->items[0]);
                if ($isKeyValue) {
                    $items = $lines->map(function ($line) {
                        if (str_contains($line, ':')) {
                            [$label, $value] = explode(':', $line, 2);
                            return ['label' => trim($label), 'value' => trim($value)];
                        }
                        return ['label' => 'Info', 'value' => $line];
                    })->all();
                } else {
                    $items = $lines->all();
                }
            }
        }

        $siteProfile->update([
            'eyebrow' => $validated['eyebrow'],
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'],
            'content' => $validated['content'],
            'items' => $items,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.profiles.index')->with('success', "Konten '{$siteProfile->title}' berhasil diperbarui.");
    }
}
