<?php

namespace App\Http\Controllers;

class CvController extends Controller
{
    public function download()
    {
        $path = config('portfolio.cv_path');

        if (! is_file($path)) {
            return redirect('/#contact');
        }

        return response()->download($path, config('portfolio.cv_name'), [
            'Content-Type'  => 'application/pdf',
            'Cache-Control' => 'no-cache',
        ]);
    }

    public static function ready(): bool
    {
        return is_file(config('portfolio.cv_path'));
    }
}
