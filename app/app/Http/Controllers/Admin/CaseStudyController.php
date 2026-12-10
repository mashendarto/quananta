<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use App\Models\Service;
use App\Support\LocaleForm;
use App\Support\Translations;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CaseStudyController extends Controller
{
    /**
     * Columns edited in one tab per language.
     */
    private const LOCALIZED_FIELDS = ['title', 'description', 'summary', 'body', 'meta_title', 'meta_description'];

    public function index()
    {
        $caseStudies = CaseStudy::with('services')->ordered()->paginate(15);

        return view('admin.case-studies.index', compact('caseStudies'));
    }

    public function create()
    {
        return view('admin.case-studies.create-edit', [
            'caseStudy' => null,
            'services' => Service::all(),
        ]);
    }

    public function store(Request $request)
    {
        $this->normalizeResults($request);
        LocaleForm::normalize($request, self::LOCALIZED_FIELDS);

        $validated = $request->validate($this->rules());

        $caseStudy = new CaseStudy([
            'title' => LocaleForm::filled($validated['title'])['id'],
            'slug' => $validated['slug'],
            'client_name' => $validated['client_name'] ?? null,
            'project_duration' => $validated['project_duration'] ?? null,
            'project_value' => $validated['project_value'] ?? null,
            'published_at' => $validated['published_at'] ?? null,
        ]);

        if (isset($validated['status'])) {
            $caseStudy->status = $validated['status'];
        }

        $this->applyTranslations($caseStudy, $validated, $request);
        $caseStudy->save();

        if (isset($validated['services'])) {
            $caseStudy->services()->sync($validated['services']);
        }

        return redirect()->route('admin.case-studies.index')
            ->with('success', 'Studi kasus berhasil dibuat.');
    }

    public function show(CaseStudy $caseStudy)
    {
        $caseStudy->load('services');

        return view('admin.case-studies.show', compact('caseStudy'));
    }

    public function edit(CaseStudy $caseStudy)
    {
        $caseStudy->load('services');

        return view('admin.case-studies.create-edit', [
            'caseStudy' => $caseStudy,
            'services' => Service::all(),
        ]);
    }

    public function update(Request $request, CaseStudy $caseStudy)
    {
        $this->normalizeResults($request);
        LocaleForm::normalize($request, self::LOCALIZED_FIELDS);

        $validated = $request->validate($this->rules($caseStudy));

        $caseStudy->fill([
            'slug' => $validated['slug'],
            'client_name' => $validated['client_name'] ?? null,
            'project_duration' => $validated['project_duration'] ?? null,
            'project_value' => $validated['project_value'] ?? null,
            'published_at' => $validated['published_at'] ?? null,
        ]);

        if (isset($validated['status'])) {
            $caseStudy->status = $validated['status'];
        }

        $this->applyTranslations($caseStudy, $validated, $request);
        $caseStudy->save();

        if (array_key_exists('services', $validated)) {
            $caseStudy->services()->sync($validated['services']);
        }

        return redirect()->route('admin.case-studies.index')
            ->with('success', 'Studi kasus berhasil diperbarui.');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(?CaseStudy $caseStudy = null): array
    {
        return [
            'title' => ['required', 'array:id,en'],
            'title.id' => ['required', 'string', 'max:255'],
            'title.en' => ['nullable', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('case_studies', 'slug')->ignore($caseStudy?->id)],
            'description' => ['required', 'array:id,en'],
            'description.id' => ['required', 'string', 'max:2000'],
            'description.en' => ['nullable', 'string', 'max:2000'],
            'summary' => ['nullable', 'array:id,en'],
            'summary.*' => ['nullable', 'string', 'max:220'],
            'body' => ['nullable', 'array:id,en'],
            'body.*' => ['nullable', 'string', 'max:20000'],
            'results' => ['nullable', 'array:id,en'],
            'results.*' => ['nullable', 'array'],
            'results.*.*' => ['nullable', 'max:255'],
            'meta_title' => ['nullable', 'array:id,en'],
            'meta_title.*' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'array:id,en'],
            'meta_description.*' => ['nullable', 'string', 'max:1000'],
            'client_name' => ['nullable', 'string', 'max:255'],
            'project_duration' => ['nullable', 'string', 'max:255'],
            'project_value' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::enum(Status::class)],
            'published_at' => ['nullable', 'date', 'before_or_now'],
            'services' => ['nullable', 'array'],
            'services.*' => ['exists:services,id'],
        ];
    }

    /**
     * Write the translatable columns for both locales. Blank values are
     * dropped so the fallback locale serves the missing language.
     *
     * @param  array<string, mixed>  $validated
     */
    private function applyTranslations(CaseStudy $caseStudy, array $validated, Request $request): void
    {
        foreach (self::LOCALIZED_FIELDS as $field) {
            if ($request->has($field)) {
                $caseStudy->setTranslations($field, LocaleForm::filled($validated[$field] ?? []));
            }
        }

        if (! $request->has('results')) {
            return;
        }

        $map = [];

        foreach (Translations::LOCALES as $locale) {
            $value = $validated['results'][$locale] ?? null;

            if (is_array($value) && $value !== []) {
                $map[$locale] = $value;
            }
        }

        $caseStudy->setTranslations('results', $map);
    }

    /**
     * The admin edits the result metrics as a JSON object so the label is the
     * copy the page shows, not a machine key. Accept that string form, the
     * per-locale map the tabs submit, and the flat array form used by tests
     * and seeders.
     */
    private function normalizeResults(Request $request): void
    {
        $results = $request->input('results');

        if (is_string($results)) {
            $results = trim($results);

            if ($results === '') {
                $request->merge(['results' => null]);

                return;
            }

            $decoded = json_decode($results, true);

            if (! is_array($decoded) || array_is_list($decoded)) {
                throw ValidationException::withMessages([
                    'results' => 'Hasil harus berupa objek JSON dengan label dan nilai, mis. {"Penghematan biaya modal": "22%"}.',
                ]);
            }

            $results = $decoded;
        }

        if (! is_array($results)) {
            return;
        }

        // A flat label => value object predates the locale tabs; it belongs to
        // Indonesian. Unknown locale keys are left alone so validation rejects
        // them instead of silently dropping data.
        if (array_intersect(array_keys($results), Translations::LOCALES) === []) {
            $results = ['id' => $results];
        }

        $clean = [];

        foreach ($results as $locale => $values) {
            if (! in_array($locale, Translations::LOCALES, true)) {
                $clean[$locale] = $values;

                continue;
            }

            if ($values === null) {
                continue;
            }

            // The tab textarea submits one JSON string per language.
            if (is_string($values)) {
                $values = trim($values);

                if ($values === '') {
                    continue;
                }

                $decoded = json_decode($values, true);

                if (! is_array($decoded) || array_is_list($decoded)) {
                    throw ValidationException::withMessages([
                        'results.'.$locale => 'Hasil harus berupa objek JSON dengan label dan nilai, mis. {"Penghematan biaya modal": "22%"}.',
                    ]);
                }

                $values = $decoded;
            }

            if (! is_array($values) || ($values !== [] && array_is_list($values))) {
                throw ValidationException::withMessages([
                    'results.'.$locale => 'Hasil harus berpasangan label dan nilai, bukan daftar.',
                ]);
            }

            $row = [];

            foreach ($values as $label => $value) {
                if (is_string($label) && trim($label) !== '' && is_scalar($value)) {
                    $row[trim($label)] = (string) $value;
                }
            }

            if ($row !== []) {
                $clean[$locale] = $row;
            }
        }

        $request->merge(['results' => $clean === [] ? null : $clean]);
    }

    public function destroy(CaseStudy $caseStudy)
    {
        // Delete media if exists
        if ($caseStudy->hasMedia('featured_image')) {
            $caseStudy->clearMediaCollection('featured_image');
        }
        if ($caseStudy->hasMedia('gallery')) {
            $caseStudy->clearMediaCollection('gallery');
        }

        $caseStudy->delete();

        return redirect()->route('admin.case-studies.index')
            ->with('success', 'Studi kasus berhasil dihapus.');
    }
}
