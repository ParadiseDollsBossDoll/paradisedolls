<?php

namespace App\Http\Controllers;

use App\Models\AcademySubmission;
use App\Services\AdminActivityNotifier;
use App\Support\Academy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Throwable;

class AcademySubmissionController extends Controller
{
    public function register(Request $request, AdminActivityNotifier $notifier): RedirectResponse
    {
        return $this->store($request, $notifier, 'registration');
    }

    public function contact(Request $request, AdminActivityNotifier $notifier): RedirectResponse
    {
        return $this->store($request, $notifier, 'enquiry');
    }

    private function store(Request $request, AdminActivityNotifier $notifier, string $type): RedirectResponse
    {
        abort_unless(Academy::availableTo($request->user()), 404);
        $rules = [
            'website' => ['prohibited'],
            $type.'.name' => ['required', 'string', 'max:255'],
            $type.'.email' => ['required', 'email', 'max:255'],
            $type.'.privacy_accepted' => ['accepted'],
        ];
        if ($type === 'registration') {
            $rules[$type.'.creator_username'] = ['required', 'string', 'max:100'];
            $rules[$type.'.whatsapp'] = ['nullable', 'string', 'max:40', 'regex:/^[+0-9\s().-]+$/'];
        } else {
            $rules[$type.'.message'] = ['required', 'string', 'max:5000'];
        }
        $bag = $type === 'registration' ? 'academyRegistration' : 'academyEnquiry';
        $data = Validator::make($request->all(), $rules)->validateWithBag($bag)[$type];
        unset($data['privacy_accepted']);
        $submission = AcademySubmission::create([...$data, 'type' => $type, 'privacy_accepted_at' => now()]);
        $title = $type === 'registration' ? 'Academy registration awaiting verification' : 'New Academy business enquiry';

        try {
            $notifier->notify(
                title: $title,
                body: 'A new '.$type.' is ready in the Academy inbox.',
                actionUrl: route('admin.academy-submissions.index', ['submission' => $submission->id], false),
                category: 'academy_'.$type,
                details: ['Name' => $submission->name, 'Email' => $submission->email, 'Creator username' => $submission->creator_username, 'WhatsApp' => $submission->whatsapp, 'Message' => $submission->message],
                emailRecipient: config('academy.admin_email'),
            );
        } catch (Throwable $exception) {
            // The durable admin inbox remains available if a notification provider fails.
            report($exception);
        }

        $fragment = $type === 'registration' ? 'academy-register' : 'academy-contact';

        return redirect()->route('academy.preview')->withFragment($fragment)->with('academy_'.$type.'_sent', true);
    }
}
