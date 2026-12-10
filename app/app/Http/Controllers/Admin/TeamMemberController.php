<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use App\Support\LocaleForm;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeamMemberController extends Controller
{
    /**
     * Columns edited in one tab per language.
     */
    private const LOCALIZED_FIELDS = ['role', 'bio'];

    public function index()
    {
        $teamMembers = TeamMember::ordered()->paginate(15);

        return view('admin.team-members.index', compact('teamMembers'));
    }

    public function create()
    {
        return view('admin.team-members.create-edit', [
            'teamMember' => null,
        ]);
    }

    public function store(Request $request)
    {
        LocaleForm::normalize($request, self::LOCALIZED_FIELDS);

        $validated = $request->validate($this->rules());

        $teamMember = new TeamMember([
            'name' => $validated['name'],
            'slug' => $validated['slug'] ?? null,
            'linkedin_url' => $validated['linkedin_url'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        if (isset($validated['status'])) {
            $teamMember->status = $validated['status'];
        }

        $this->applyTranslations($teamMember, $validated, $request);
        $teamMember->save();

        return redirect()->route('admin.team-members.index')
            ->with('success', 'Anggota tim berhasil dibuat.');
    }

    public function show(TeamMember $teamMember)
    {
        return view('admin.team-members.show', compact('teamMember'));
    }

    public function edit(TeamMember $teamMember)
    {
        return view('admin.team-members.create-edit', compact('teamMember'));
    }

    public function update(Request $request, TeamMember $teamMember)
    {
        LocaleForm::normalize($request, self::LOCALIZED_FIELDS);

        $validated = $request->validate($this->rules($teamMember));

        $teamMember->fill([
            'name' => $validated['name'],
            'slug' => $validated['slug'] ?? $teamMember->slug,
            'linkedin_url' => $validated['linkedin_url'] ?? null,
        ]);

        if (array_key_exists('sort_order', $validated)) {
            $teamMember->sort_order = $validated['sort_order'];
        }

        if (isset($validated['status'])) {
            $teamMember->status = $validated['status'];
        }

        $this->applyTranslations($teamMember, $validated, $request);
        $teamMember->save();

        return redirect()->route('admin.team-members.index')
            ->with('success', 'Anggota tim berhasil diperbarui.');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(?TeamMember $teamMember = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('team_members', 'slug')->ignore($teamMember?->id)],
            'role' => ['nullable', 'array:id,en'],
            'role.*' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'array:id,en'],
            'bio.*' => ['nullable', 'string', 'max:5000'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'status' => ['nullable', Rule::enum(Status::class)],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    /**
     * Write the translatable columns for both locales. Blank values are
     * dropped so the fallback locale serves the missing language.
     *
     * @param  array<string, mixed>  $validated
     */
    private function applyTranslations(TeamMember $teamMember, array $validated, Request $request): void
    {
        foreach (self::LOCALIZED_FIELDS as $field) {
            if ($request->has($field)) {
                $teamMember->setTranslations($field, LocaleForm::filled($validated[$field] ?? []));
            }
        }
    }

    public function destroy(TeamMember $teamMember)
    {
        // Delete photo media if exists
        if ($teamMember->hasMedia('photo')) {
            $teamMember->clearMediaCollection('photo');
        }

        $teamMember->delete();

        return redirect()->route('admin.team-members.index')
            ->with('success', 'Anggota tim berhasil dihapus.');
    }
}
