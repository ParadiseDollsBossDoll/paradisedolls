<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AcademyPreviewController extends Controller
{
    public function __invoke(Request $request): Response
    {
        // Keep this client preview private until referral intake is ready and approved.
        abort_unless(app()->environment(['local', 'testing']) || $request->user()?->isAdmin(), 404);

        return response()->view('marketing.academy', [
            'referralCode' => '',
            'referralReferrer' => null,
        ])->header('X-Robots-Tag', 'noindex, nofollow')
            ->header('Cache-Control', 'private, no-store');
    }
}
