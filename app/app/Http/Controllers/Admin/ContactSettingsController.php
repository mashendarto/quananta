<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ContactSettings;
use App\Support\ContentCache;
use Illuminate\Http\Request;

/**
 * Admin editor for the Contact page copy.
 *
 * The page title and meta stay in Pages; the form labels are UI copy in
 * lang/site.php. Everything a visitor reads in the masthead or the info rail
 * is edited here, in both locales, and falls back to the approved default
 * when a field is left blank.
 */
class ContactSettingsController extends Controller
{
    public function edit()
    {
        return view('admin.contact-settings.edit', [
            'content' => ContactSettings::resolved(),
        ]);
    }

    public function update(Request $request, ContentCache $cache)
    {
        $validated = $request->validate([
            'hero_subtitle' => ['nullable', 'array'],
            'hero_subtitle.id' => ['nullable', 'string', 'max:500'],
            'hero_subtitle.en' => ['nullable', 'string', 'max:500'],

            'address' => ['nullable', 'array'],
            'address.id' => ['nullable', 'string', 'max:255'],
            'address.en' => ['nullable', 'string', 'max:255'],

            'email' => ['nullable', 'array'],
            'email.id' => ['nullable', 'string', 'email', 'max:255'],
            'email.en' => ['nullable', 'string', 'email', 'max:255'],

            'phone' => ['nullable', 'array'],
            'phone.id' => ['nullable', 'string', 'max:40'],
            'phone.en' => ['nullable', 'string', 'max:40'],

            'hours' => ['nullable', 'array'],
            'hours.id' => ['nullable', 'string', 'max:255'],
            'hours.en' => ['nullable', 'string', 'max:255'],

            'map_title' => ['nullable', 'array'],
            'map_title.id' => ['nullable', 'string', 'max:120'],
            'map_title.en' => ['nullable', 'string', 'max:120'],
        ]);

        ContactSettings::save($validated);

        $cache->bump();

        return redirect()->route('admin.contact-settings.edit')
            ->with('success', 'Konten halaman Kontak disimpan.');
    }
}
