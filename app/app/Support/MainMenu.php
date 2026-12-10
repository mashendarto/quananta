<?php

namespace App\Support;

use App\Models\Page;
use App\Models\Setting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Route;

/**
 * The main navigation, editable from the dashboard.
 *
 * The menu is a single `settings` row holding a JSON list of top-level items.
 * Each item has a label per locale, a link (route, CMS page, custom URL, or
 * the automatic "list every published service" block) and an optional list of
 * one-level children — the header dropdowns and the mobile accordions both
 * render from the same structure.
 *
 * With no stored row the approved chrome menu is returned, so a fresh install
 * (and every test that does not touch the menu) renders exactly the menu that
 * was signed off. Saving replaces the list; deleting the row restores defaults.
 */
final class MainMenu
{
    public const KEY = 'nav.main_menu';

    public const MAX_ITEMS = 8;

    public const MAX_CHILDREN = 8;

    public const MAX_LABEL = 40;

    public const MAX_URL = 500;

    public const AUTO_SERVICES = 'services';

    /**
     * Routes an editor may pick, keyed by route name and valued by the nav
     * label in lang/site.php.
     *
     * @var array<string, string>
     */
    public const ROUTES = [
        'home' => 'site.nav.home',
        'services' => 'site.nav.services',
        'case-studies' => 'site.nav.case-studies',
        'blog' => 'site.nav.insights',
        'blog.rss' => 'site.nav.rss',
        'about' => 'site.nav.about',
        'team' => 'site.nav.team',
        'contact' => 'site.nav.contact',
    ];

    /**
     * Section patterns for a top-level item: the trigger stays marked while any
     * page of the section is open. "About" covers Team because the approved
     * chrome treats the roster as part of that section.
     *
     * @var array<string, list<string>>
     */
    private const SECTION_PATTERNS = [
        'home' => ['home'],
        'services' => ['services*'],
        'case-studies' => ['case-studies*'],
        'blog' => ['blog*'],
        'blog.rss' => ['blog.rss'],
        'about' => ['about', 'team'],
        'team' => ['team'],
        'contact' => ['contact'],
    ];

    /** @var list<string> */
    public const TYPES = ['route', 'page', 'url', self::AUTO_SERVICES];

    public static function defaults(): array
    {
        return [
            self::item('beranda', 'site.nav.home', 'route', 'home'),
            self::item('layanan', 'site.nav.services', self::AUTO_SERVICES, self::AUTO_SERVICES),
            self::item('studi-kasus', 'site.nav.case-studies', 'route', 'case-studies'),
            self::item('wawasan', 'site.nav.insights', 'route', 'blog', [
                self::item('semua-wawasan', 'site.nav.all_insights', 'route', 'blog', [], true),
                self::item('blog', 'site.nav.blog', 'route', 'blog'),
                self::item('rss', 'site.nav.rss', 'route', 'blog.rss'),
            ]),
            self::item('tentang', 'site.nav.about', 'route', 'about', [
                self::item('tentang-kami', 'site.nav.about_us', 'route', 'about'),
                self::item('tim', 'site.nav.team', 'route', 'team'),
            ]),
        ];
    }

    /**
     * The stored list, or null when the row is missing/unreadable.
     *
     * @return list<array<string, mixed>>|null
     */
    public static function stored(): ?array
    {
        $value = Setting::query()->where('key', self::KEY)->value('value');

        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        $decoded = json_decode($value, true);

        if (! is_array($decoded) || ! array_is_list($decoded)) {
            return null;
        }

        return array_values(array_filter($decoded, 'is_array'));
    }

    /**
     * Stored menu when it exists, the approved chrome menu otherwise.
     *
     * @return list<array<string, mixed>>
     */
    public static function effective(): array
    {
        return self::stored() ?? self::defaults();
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    public static function save(array $items): void
    {
        Setting::query()->updateOrCreate(
            ['key' => self::KEY],
            ['value' => json_encode($items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)],
        );
    }

    public static function delete(): void
    {
        Setting::query()->where('key', self::KEY)->delete();
    }

    /**
     * Presentation shape consumed by the header and the mobile dialog.
     *
     * @param  list<array<string, mixed>>  $items
     * @param  iterable<int, mixed>  $services  Published services for the auto block.
     * @return list<array{id: string, label: string, url: string, external: bool, active: bool, has_children: bool, children: list<array<string, mixed>>}>
     */
    public static function forDisplay(array $items, iterable $services = []): array
    {
        $services = collect($services);
        $display = [];

        foreach ($items as $item) {
            $type = self::type($item);

            if ($type === null) {
                continue;
            }

            $target = self::target($item);

            $children = $type === self::AUTO_SERVICES
                ? self::serviceChildren($services)
                : self::childDisplay($item['children'] ?? []);

            $display[] = [
                'id' => self::id($item),
                'label' => self::label($item),
                'url' => self::urlFor($type, $target),
                'external' => self::isExternal($type, $target),
                'active' => self::isActive($type, $target, false),
                'has_children' => $children !== [],
                'children' => $children,
            ];
        }

        return $display;
    }

    /**
     * Shape the admin form edits: link becomes a single select value so the
     * editor does not have to juggle separate type and target fields.
     *
     * @return list<array<string, mixed>>
     */
    public static function editable(): array
    {
        return array_map(self::editableItem(...), self::effective());
    }

    /**
     * Options for the top-level link picker, grouped for the <select>.
     *
     * @return array<string, list<array{value: string, label: string}>>
     */
    public static function rootLinkGroups(): array
    {
        $groups = [
            'Tautan situs' => self::routeOptions(),
            'Daftar dinamis' => [[
                'value' => self::AUTO_SERVICES,
                'label' => 'Daftar layanan otomatis (mengikuti konten Layanan)',
            ]],
        ];

        $pages = self::pageOptions();

        if ($pages !== []) {
            $groups['Halaman'] = $pages;
        }

        return $groups;
    }

    /**
     * Options for a sub-menu link: the same site links, without the automatic
     * service list (that block only makes sense as a dropdown of its own).
     *
     * @return array<string, list<array{value: string, label: string}>>
     */
    public static function childLinkGroups(): array
    {
        $groups = ['Tautan situs' => self::routeOptions()];

        $pages = self::pageOptions();

        if ($pages !== []) {
            $groups['Halaman'] = $pages;
        }

        return $groups;
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public static function routeOptions(): array
    {
        $options = [];

        foreach (self::ROUTES as $route => $key) {
            $options[] = [
                'value' => 'route:'.$route,
                'label' => (string) __($key, [], 'id'),
            ];
        }

        return $options;
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public static function pageOptions(): array
    {
        return Page::query()
            ->orderBy('slug')
            ->get()
            ->map(fn (Page $page): array => [
                'value' => 'page:'.$page->slug,
                'label' => (string) $page->title,
            ])
            ->values()
            ->all();
    }

    public static function type(array $item): ?string
    {
        $type = $item['type'] ?? null;

        return is_string($type) && in_array($type, self::TYPES, true) ? $type : null;
    }

    public static function target(array $item): string
    {
        $target = $item['target'] ?? '';

        return is_string($target) ? $target : '';
    }

    public static function id(array $item): string
    {
        $id = $item['id'] ?? '';

        return is_string($id) && $id !== '' ? $id : 'menu-item';
    }

    public static function label(array $item): string
    {
        $labels = $item['label'] ?? [];

        if (! is_array($labels)) {
            return '';
        }

        $locale = app()->getLocale();
        $label = is_string($labels[$locale] ?? null) ? trim($labels[$locale]) : '';

        if ($label === '') {
            $fallback = default_locale();
            $label = is_string($labels[$fallback] ?? null) ? trim($labels[$fallback]) : '';
        }

        return $label;
    }

    public static function isExternal(string $type, string $target): bool
    {
        return $type === 'url' && preg_match('~^https?://~i', $target) === 1;
    }

    /**
     * Absolute URL for a link target. Unknown route names degrade to the home
     * page instead of throwing a RouteNotFoundException from the header.
     */
    public static function urlFor(string $type, string $target): string
    {
        return match ($type) {
            'page' => localized_route('pages.show', ['slug' => $target]),
            'url' => $target,
            default => self::routeUrl($target),
        };
    }

    public static function routeUrl(string $name): string
    {
        $locale = app()->getLocale();
        $localized = $locale === default_locale() ? $name : $locale.'.'.$name;

        if (Route::has($localized)) {
            return route($localized);
        }

        if (Route::has($name)) {
            return route($name);
        }

        return url('/');
    }

    public static function isActive(string $type, string $target, bool $isChild): bool
    {
        if ($type === 'url') {
            $path = parse_url($target, PHP_URL_PATH);

            return is_string($path) && $path !== '/' && request()->is(ltrim($path, '/'));
        }

        if ($type === 'page') {
            return request()->routeIs('pages.show')
                && (string) request()->route('slug') === $target;
        }

        if ($type === self::AUTO_SERVICES) {
            return request()->routeIs('services*');
        }

        $patterns = $isChild
            ? ($target === 'services' ? ['services*'] : [$target])
            : (self::SECTION_PATTERNS[$target] ?? [$target]);

        return $patterns !== [] && request()->routeIs($patterns);
    }

    /**
     * @param  list<string>  $keys  lang/site.php nav keys
     */
    private static function item(string $id, string $key, string $type, string $target, array $children = [], bool $emphasis = false): array
    {
        return [
            'id' => $id,
            'label' => [
                'id' => (string) Lang::get($key, [], 'id'),
                'en' => (string) Lang::get($key, [], 'en'),
            ],
            'type' => $type,
            'target' => $target,
            'emphasis' => $emphasis,
            'children' => array_values($children),
        ];
    }

    /**
     * @param  Collection<int, mixed>  $services
     * @return list<array<string, mixed>>
     */
    private static function serviceChildren(Collection $services): array
    {
        $children = [[
            'id' => 'all-services',
            'label' => (string) __('site.nav.all_services'),
            'url' => self::routeUrl('services'),
            'external' => false,
            'active' => request()->routeIs('services'),
            'emphasis' => true,
        ]];

        foreach ($services as $service) {
            $children[] = [
                'id' => 'service-'.$service->getKey(),
                'label' => (string) $service->title,
                'url' => localized_route('services.show', $service),
                'external' => false,
                'active' => false,
                'emphasis' => false,
            ];
        }

        return $children;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private static function childDisplay(mixed $children): array
    {
        if (! is_array($children)) {
            return [];
        }

        $display = [];

        foreach ($children as $child) {
            if (! is_array($child)) {
                continue;
            }

            $type = self::type($child);

            if ($type === null || $type === self::AUTO_SERVICES) {
                continue;
            }

            $target = self::target($child);

            $display[] = [
                'id' => self::id($child),
                'label' => self::label($child),
                'url' => self::urlFor($type, $target),
                'external' => self::isExternal($type, $target),
                'active' => self::isActive($type, $target, true),
                'emphasis' => (bool) ($child['emphasis'] ?? false),
            ];
        }

        return $display;
    }

    /**
     * @return array<string, mixed>
     */
    private static function editableItem(array $item): array
    {
        $type = self::type($item) ?? 'route';
        $target = self::target($item);

        return [
            'id' => self::id($item),
            'label' => self::labelPair($item),
            'link' => self::linkValue($type, $target),
            'custom_url' => $type === 'url' ? $target : '',
            'children' => $type === self::AUTO_SERVICES
                ? []
                : array_values(array_map(self::editableChild(...), self::children($item))),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function editableChild(array $item): array
    {
        $type = self::type($item) ?? 'route';

        if ($type === self::AUTO_SERVICES) {
            $type = 'route';
        }

        return [
            'id' => self::id($item),
            'label' => self::labelPair($item),
            'link' => self::linkValue($type, self::target($item)),
            'custom_url' => $type === 'url' ? self::target($item) : '',
            'emphasis' => (bool) ($item['emphasis'] ?? false),
        ];
    }

    /**
     * @return array{id: string, en: string}
     */
    private static function labelPair(array $item): array
    {
        $labels = is_array($item['label'] ?? null) ? $item['label'] : [];

        return [
            'id' => is_string($labels['id'] ?? null) ? $labels['id'] : '',
            'en' => is_string($labels['en'] ?? null) ? $labels['en'] : '',
        ];
    }

    private static function linkValue(string $type, string $target): string
    {
        return match ($type) {
            self::AUTO_SERVICES => self::AUTO_SERVICES,
            'page' => 'page:'.$target,
            'url' => 'url',
            default => 'route:'.$target,
        };
    }

    /**
     * @return list<array<string, mixed>>
     */
    private static function children(array $item): array
    {
        $children = $item['children'] ?? [];

        if (! is_array($children)) {
            return [];
        }

        return array_values(array_filter($children, 'is_array'));
    }
}
