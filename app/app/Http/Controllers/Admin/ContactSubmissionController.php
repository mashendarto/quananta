<?php

namespace App\Http\Controllers\Admin;

use App\Enums\LeadStatus;
use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactSubmissionController extends Controller
{
    public function index()
    {
        $submissions = ContactSubmission::orderByDesc('created_at')->paginate(15);

        return view('admin.contact-submissions.index', compact('submissions'));
    }

    public function show(ContactSubmission $contactSubmission)
    {
        return view('admin.contact-submissions.show', compact('contactSubmission'));
    }

    public function create()
    {
        // Contact submissions are created via public form, not in admin
        abort(404);
    }

    public function store(Request $request)
    {
        // Contact submissions are created via public form, not in admin
        abort(404);
    }

    public function edit(ContactSubmission $contactSubmission)
    {
        return view('admin.contact-submissions.show', [
            'contactSubmission' => $contactSubmission,
            'isEditing' => true,
        ]);
    }

    public function update(Request $request, ContactSubmission $contactSubmission)
    {
        $validated = $request->validate([
            'status' => ['nullable', Rule::enum(LeadStatus::class)],
            'notes' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
            'responded_at' => 'nullable|date|before_or_now',
        ]);

        $contactSubmission->update($validated);

        return redirect()->route('admin.contact-submissions.index')
            ->with('success', 'Pemuasan kontak berhasil diperbarui.');
    }

    public function destroy(ContactSubmission $contactSubmission)
    {
        $contactSubmission->delete();

        return redirect()->route('admin.contact-submissions.index')
            ->with('success', 'Pemuasan kontak berhasil dihapus.');
    }
}
