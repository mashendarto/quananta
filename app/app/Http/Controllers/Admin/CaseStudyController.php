<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CaseStudyController extends Controller
{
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

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:case_studies,slug',
            'description' => 'required|string',
            'summary' => 'nullable|string|max:220',
            'body' => 'nullable|string|max:20000',
            'results' => ['nullable', 'array'],
            'results.*' => ['nullable', 'max:255'],
            'client_name' => 'nullable|string|max:255',
            'project_duration' => 'nullable|string|max:255',
            'project_value' => 'nullable|string|max:255',
            'status' => ['nullable', Rule::enum(Status::class)],
            'published_at' => 'nullable|date|before_or_now',
            'services' => 'nullable|array',
            'services.*' => 'exists:services,id',
        ]);

        $caseStudy = CaseStudy::create($validated);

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

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:case_studies,slug,'.$caseStudy->id,
            'description' => 'required|string',
            'summary' => 'nullable|string|max:220',
            'body' => 'nullable|string|max:20000',
            'results' => ['nullable', 'array'],
            'results.*' => ['nullable', 'max:255'],
            'client_name' => 'nullable|string|max:255',
            'project_duration' => 'nullable|string|max:255',
            'project_value' => 'nullable|string|max:255',
            'status' => ['nullable', Rule::enum(Status::class)],
            'published_at' => 'nullable|date|before_or_now',
            'services' => 'nullable|array',
            'services.*' => 'exists:services,id',
        ]);

        $caseStudy->update($validated);

        if (array_key_exists('services', $validated)) {
            $caseStudy->services()->sync($validated['services']);
        }

        return redirect()->route('admin.case-studies.index')
            ->with('success', 'Studi kasus berhasil diperbarui.');
    }

    /**
     * The admin edits the result metrics as a JSON object so the label is the
     * copy the page shows, not a machine key. Accept that string form and keep
     * the array form used by tests and seeders.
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

        if ($results !== [] && array_is_list($results)) {
            throw ValidationException::withMessages([
                'results' => 'Hasil harus berpasangan label dan nilai, bukan daftar.',
            ]);
        }

        $clean = [];

        foreach ($results as $label => $value) {
            if (is_string($label) && trim($label) !== '' && is_scalar($value)) {
                $clean[trim($label)] = (string) $value;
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
