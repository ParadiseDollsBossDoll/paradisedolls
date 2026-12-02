<?php

namespace App\Support;

class ApplicationAgreement
{
    public static function snapshot(): string
    {
        return view('components.application-terms')->render();
    }
}
