<x-admin-layout>
    <div class="mx-auto max-w-5xl space-y-6 text-boss-ivory">
        <h1 class="pd-heading">Academy Inbox</h1>
        <p>Match each creator username to the completed referral registration before marking it verified. Verification here records your check; it does not create an agency account or grant course access. Arrange the creator’s account and course access separately after verification.</p>
        <nav class="flex flex-wrap gap-4" aria-label="Submission filters">
            <a class="pd-btn-secondary" href="{{ route('admin.academy-submissions.index') }}">All</a>
            <a class="pd-btn-secondary" href="{{ route('admin.academy-submissions.index', ['type' => 'registration']) }}">Registrations</a>
            <a class="pd-btn-secondary" href="{{ route('admin.academy-submissions.index', ['type' => 'enquiry']) }}">Business enquiries</a>
        </nav>
        @if (session('status'))<p role="status">{{ session('status') }}</p>@endif
        <x-input-error :messages="$errors->all()" />
        @forelse ($submissions as $submission)
            @php
                $recoverReview = (string) old('submission_id') === (string) $submission->id;
                $reviewStatus = $recoverReview ? old('status', $submission->status) : $submission->status;
                $reviewNotes = $recoverReview ? old('review_notes', $submission->review_notes) : $submission->review_notes;
            @endphp
            <article class="rounded-xl border border-white/20 bg-boss-panel p-6 space-y-4">
                <h2 class="text-xl font-bold">{{ $submission->name }} · {{ ucfirst($submission->type) }}</h2>
                <dl class="space-y-2 break-words">
                    <div><dt class="font-bold">Email</dt><dd>{{ $submission->email }}</dd></div>
                    @if ($submission->creator_username)<div><dt class="font-bold">Creator username</dt><dd>{{ $submission->creator_username }}</dd></div>@endif
                    @if ($submission->whatsapp)<div><dt class="font-bold">WhatsApp</dt><dd>{{ $submission->whatsapp }}</dd></div>@endif
                    @if ($submission->message)<div><dt class="font-bold">Message</dt><dd class="whitespace-pre-line">{{ $submission->message }}</dd></div>@endif
                    <div><dt class="font-bold">Received</dt><dd>{{ $submission->created_at->format('d M Y H:i') }} · {{ ucfirst($submission->status) }}</dd></div>
                    @if ($submission->reviewed_at)<div><dt class="font-bold">Last review</dt><dd>{{ $submission->reviewed_at->format('d M Y H:i') }} · Staff #{{ $submission->reviewed_by }}</dd></div>@endif
                </dl>
                <form method="POST" action="{{ route('admin.academy-submissions.update', $submission) }}" class="space-y-4">
                    @csrf @method('PATCH')
                    <input type="hidden" name="submission_id" value="{{ $submission->id }}">
                    <label class="block" for="submission-status-{{ $submission->id }}">Status</label>
                    <select class="pd-input" name="status" id="submission-status-{{ $submission->id }}">
                        @foreach ($submission->type === 'registration' ? ['pending', 'verified', 'rejected'] : ['pending', 'resolved'] as $status)
                            <option value="{{ $status }}" @selected($reviewStatus === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    <label class="block" for="submission-review-{{ $submission->id }}">Review notes / verification evidence</label>
                    <textarea class="pd-input w-full" name="review_notes" id="submission-review-{{ $submission->id }}" rows="3" maxlength="2000">{{ $reviewNotes }}</textarea>
                    <button class="pd-btn-primary" type="submit">Save Review</button>
                </form>
            </article>
        @empty
            <p>No Academy submissions yet.</p>
        @endforelse
        {{ $submissions->links() }}
    </div>
</x-admin-layout>
