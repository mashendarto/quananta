{{--
    A labelled pair of inputs for one translatable string (ID + EN).

    Kept local to the admin so the About editor can render ~18 fields without
    repeating the same markup. A blank value is allowed on purpose: the support
    class falls back to lang/site.php, and the placeholder shows what that
    fallback currently is.
--}}
@props([
    'name',
    'label',
    'value' => ['id' => '', 'en' => ''],
    'placeholder' => ['id' => '', 'en' => ''],
    'hint' => null,
    'rows' => null,
])

@php
    $id = 'field-'.str_replace(['[', ']', '.'], '-', $name);
    $inputClasses = 'block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white';
@endphp

<div {{ $attributes->merge(['class' => 'space-y-2']) }}>
    <label for="{{ $id }}-id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
        {{ $label }}
    </label>

    @if($hint)
        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $hint }}</p>
    @endif

    <div class="grid gap-2 sm:grid-cols-2">
        @foreach(['id' => 'ID', 'en' => 'EN'] as $locale => $language)
            <div>
                <label for="{{ $id }}-{{ $locale }}" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                    {{ $language }}
                </label>

                @if($rows)
                    <textarea id="{{ $id }}-{{ $locale }}"
                              name="{{ $name }}[{{ $locale }}]"
                              rows="{{ $rows }}"
                              placeholder="{{ $placeholder[$locale] ?? '' }}"
                              class="{{ $inputClasses }}">{{ $value[$locale] ?? '' }}</textarea>
                @else
                    <input id="{{ $id }}-{{ $locale }}"
                           type="text"
                           name="{{ $name }}[{{ $locale }}]"
                           value="{{ $value[$locale] ?? '' }}"
                           placeholder="{{ $placeholder[$locale] ?? '' }}"
                           class="{{ $inputClasses }}">
                @endif
            </div>
        @endforeach
    </div>
</div>