<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ContentCache;
use App\Support\HomeHeroSettings;
use Illuminate\Http\Request;

/**
 * Admin switches for Home's hero proof points (metrics and partner strip).
 *
 * The settings live in the cached Home data fragment, so saving must bump the
 * content cache or the public page would keep the old state until the TTL.
 */
class HomeSettingsController extends Controller
{
    public function edit()
    {
        return view('admin.home-settings.edit', [
            'state' => HomeHeroSettings::current(),
            'metrics' => HomeHeroSettings::metricItems(),
            'partners' => HomeHeroSettings::partnerItem(),
        ]);
    }

    public function update(Request $request, ContentCache $cache)
    {
        $validated = $request->validate([
            'settings' => ['nullable', 'array'],
            'settings.*' => ['nullable', 'in:0,1'],
        ]);

        HomeHeroSettings::save($validated['settings'] ?? []);

        $cache->bump();

        return redirect()->route('admin.home-settings.edit')
            ->with('success', 'Pengaturan beranda disimpan.');
    }
}
