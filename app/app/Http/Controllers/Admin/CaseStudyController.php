<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:case_studies,slug',
            'description' => 'required|string',
            'results' => 'nullable|array',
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
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:case_studies,slug,'.$caseStudy->id,
            'description' => 'required|string',
            'results' => 'nullable|array',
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

    public function destroy(CaseStudy $caseStudy)
    {
        // Delete media if exists
        if ($caseStudy->hasMedia('featured_image')) {
            $caseStudy->clearMediaCollections('featured_image');
        }
        if ($caseStudy->hasMedia('gallery')) {
            $caseStudy->clearMediaCollections('gallery');
        }

        $caseStudy->delete();

        return redirect()->route('admin.case-studies.index')
            ->with('success', 'Studi kasus berhasil dihapus.');
    }
}
