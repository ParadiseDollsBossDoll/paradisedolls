<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademySubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminAcademySubmissionController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->query('type');
        $query = AcademySubmission::query();
        if (in_array($type, ['registration', 'enquiry'], true)) {
            $query->where('type', $type);
        }
        if ($request->filled('submission')) {
            $query->whereKey((int) $request->query('submission'));
        }

        return view('admin.academy-submissions.index', ['submissions' => $query->latest()->paginate(20)->withQueryString()]);
    }

    public function update(Request $request, AcademySubmission $submission): RedirectResponse
    {
        $statuses = $submission->type === 'registration' ? ['pending', 'verified', 'rejected'] : ['pending', 'resolved'];
        $validated = $request->validate([
            'status' => ['required', Rule::in($statuses)],
            'review_notes' => ['required_unless:status,pending', 'nullable', 'string', 'max:2000'],
        ]);
        $submission->status = $validated['status'];
        $submission->review_notes = $validated['review_notes'] ?? null;
        $submission->reviewed_by = $request->user()->id;
        $submission->reviewed_at = now();
        $submission->save();

        return redirect()->route('admin.academy-submissions.index')->with('status', 'Academy review saved. Course access is managed separately after referral verification.');
    }
}
