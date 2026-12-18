<?php

namespace App\Http\Controllers;

use App\Support\Academy;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AcademyPreviewController extends Controller
{
    public function __invoke(Request $request): Response
    {
        // Respect the publication setting while retaining administrator preview access.
        abort_unless(Academy::availableTo($request->user()), 404);

        $response = response()->view('marketing.academy', [
            'referralCode' => '',
            'referralReferrer' => null,
        ])->header('Cache-Control', 'private, no-store');

        if (! config('academy.published')) {
            $response->header('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}
