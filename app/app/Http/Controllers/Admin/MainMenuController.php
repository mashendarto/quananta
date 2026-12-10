<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Rules\ValidMainMenu;
use App\Support\ContentCache;
use App\Support\MainMenu;
use Illuminate\Http\Request;

/**
 * Admin editor for the main navigation.
 *
 * The desktop header and the mobile dialog both render from the one menu
 * stored here, so the two chrome surfaces can never drift apart. Saving
 * replaces the whole list; "kembalikan bawaan" deletes the row so the
 * approved defaults return.
 */
class MainMenuController extends Controller
{
    public function edit()
    {
        return view('admin.main-menu.edit', [
            'items' => MainMenu::editable(),
            'rootGroups' => MainMenu::rootLinkGroups(),
            'childGroups' => MainMenu::childLinkGroups(),
            'isCustom' => MainMenu::stored() !== null,
            'maxItems' => MainMenu::MAX_ITEMS,
            'maxChildren' => MainMenu::MAX_CHILDREN,
        ]);
    }

    public function update(Request $request, ContentCache $cache)
    {
        $rule = new ValidMainMenu;

        $request->validate([
            'menu' => ['required', $rule],
        ]);

        MainMenu::save($rule->normalized() ?? []);

        $cache->bump();

        return redirect()->route('admin.main-menu.edit')
            ->with('success', 'Menu utama disimpan.');
    }

    public function reset(ContentCache $cache)
    {
        MainMenu::delete();

        $cache->bump();

        return redirect()->route('admin.main-menu.edit')
            ->with('success', 'Menu utama dikembalikan ke bawaan.');
    }
}
