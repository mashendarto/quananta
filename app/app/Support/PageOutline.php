<?php

namespace App\Support;

/**
 * Turns a page's content blocks into numbered sections for the legal and
 * generic page templates.
 *
 * The editor builds those pages as heading (level 2) + text pairs. Grouping
 * them here keeps the view free of block-shape knowledge and lets the table of
 * contents follow whatever the editor writes: adding, removing, or reordering
 * a heading pair changes both the section list and the index, so the two can
 * never disagree.
 *
 * Blocks that are neither headings nor text (an image, a quote) are returned
 * untouched in `rest` and rendered by the normal block renderer, so a page can
 * still hold content beyond the outline.
 */
final class PageOutline
{
    /**
     * @param  list<array{id?: string, type?: string, data?: array<string, mixed>}>  $blocks
     * @return array{
     *     sections: list<array{id: string, number: string, title: string, level: int, paragraphs: list<string>}>,
     *     rest: list<array{id?: string, type?: string, data?: array<string, mixed>}>
     * }
     */
    public static function split(array $blocks): array
    {
        $sections = [];
        $rest = [];
        $current = null;

        foreach ($blocks as $block) {
            if (! is_array($block)) {
                continue;
            }

            $type = (string) ($block['type'] ?? '');
            $data = is_array($block['data'] ?? null) ? $block['data'] : [];

            if ($type === 'heading') {
                $title = trim((string) ($data['text'] ?? ''));

                if ($title === '') {
                    continue;
                }

                if ($current !== null) {
                    $sections[] = $current;
                }

                $level = (string) ($data['level'] ?? '2') === '3' ? 3 : 2;

                $current = [
                    'number' => $level === 2 ? self::number($sections) : '',
                    'title' => $title,
                    'level' => $level,
                    'paragraphs' => [],
                ];

                continue;
            }

            if ($type === 'text' && $current !== null) {
                foreach (self::paragraphs((string) ($data['text'] ?? '')) as $paragraph) {
                    $current['paragraphs'][] = $paragraph;
                }

                continue;
            }

            $rest[] = $block;
        }

        if ($current !== null) {
            $sections[] = $current;
        }

        // Anchor ids follow the visible number, so a level-3 sub-label never
        // shifts the anchor for the next numbered section.
        foreach ($sections as $index => $section) {
            $sections[$index]['id'] = $section['level'] === 2 ? 'bagian-'.$section['number'] : '';
        }

        return ['sections' => $sections, 'rest' => $rest];
    }

    /**
     * The next two-digit number for a level-2 section. Level-3 headings are
     * sub-labels, so they never consume a number.
     *
     * @param  list<array{level: int}>  $sections
     */
    private static function number(array $sections): string
    {
        $used = count(array_filter($sections, fn (array $section): bool => $section['level'] === 2));

        return str_pad((string) ($used + 1), 2, '0', STR_PAD_LEFT);
    }

    /**
     * The table of contents lists top-level headings only; a level-3 heading is
     * a sub-label inside a section.
     *
     * @param  list<array{id: string, number: string, title: string, level: int}>  $sections
     * @return list<array{id: string, number: string, title: string}>
     */
    public static function toc(array $sections): array
    {
        return array_values(array_map(
            fn (array $section): array => [
                'id' => $section['id'],
                'number' => $section['number'],
                'title' => $section['title'],
            ],
            array_filter($sections, fn (array $section): bool => $section['level'] === 2),
        ));
    }

    /**
     * Split on blank lines, keeping intentional single line breaks inside a
     * paragraph. Empty pieces are dropped so a stray newline never renders an
     * empty paragraph.
     *
     * @return list<string>
     */
    private static function paragraphs(string $text): array
    {
        return collect(preg_split('/\R{2,}/', trim($text)) ?: [])
            ->map(fn (string $paragraph): string => trim($paragraph))
            ->filter()
            ->values()
            ->all();
    }
}
