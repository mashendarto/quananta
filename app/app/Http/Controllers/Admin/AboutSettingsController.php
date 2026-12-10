<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AboutSettings;
use App\Support\ContentCache;
use Illuminate\Http\Request;

/**
 * Admin editor for the About page copy.
 *
 * The page title, meta and Open Graph image stay in Pages; the team roster
 * stays in Team. Everything else on /about is edited here, in both locales,
 * and falls back to lang/site.php when a field is left blank.
 */
class AboutSettingsController extends Controller
{
    public function edit()
    {
        return view('admin.about-settings.edit', [
            'content' => AboutSettings::resolved(),
        ]);
    }

    public function update(Request $request, ContentCache $cache)
    {
        $validated = $request->validate([
            'hero_subtitle' => ['nullable', 'array'],
            'hero_subtitle.id' => ['nullable', 'string', 'max:500'],
            'hero_subtitle.en' => ['nullable', 'string', 'max:500'],

            'story' => ['nullable', 'array'],
            'story.*.id' => ['nullable', 'string', 'max:4000'],
            'story.*.en' => ['nullable', 'string', 'max:4000'],

            'vision' => ['nullable', 'array'],
            'vision.id' => ['nullable', 'string', 'max:1000'],
            'vision.en' => ['nullable', 'string', 'max:1000'],

            'values' => ['nullable', 'array'],
            'values.*.title.id' => ['nullable', 'string', 'max:255'],
            'values.*.title.en' => ['nullable', 'string', 'max:255'],
            'values.*.desc.id' => ['nullable', 'string', 'max:1000'],
            'values.*.desc.en' => ['nullable', 'string', 'max:1000'],

            'team_intro' => ['nullable', 'array'],
            'team_intro.id' => ['nullable', 'string', 'max:1000'],
            'team_intro.en' => ['nullable', 'string', 'max:1000'],

            'partners_title' => ['nullable', 'array'],
            'partners_title.id' => ['nullable', 'string', 'max:255'],
            'partners_title.en' => ['nullable', 'string', 'max:255'],

            'partners_subtitle' => ['nullable', 'array'],
            'partners_subtitle.id' => ['nullable', 'string', 'max:500'],
            'partners_subtitle.en' => ['nullable', 'string', 'max:500'],

            'partner_names' => ['nullable', 'array'],
            'partner_names.*.id' => ['nullable', 'string', 'max:120'],
            'partner_names.*.en' => ['nullable', 'string', 'max:120'],
        ]);

        AboutSettings::save($validated);

        $cache->bump();

        return redirect()->route('admin.about-settings.edit')
            ->with('success', 'Konten halaman Tentang disimpan.');
    }
}
