<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /** The site is one page. */
    public function index(): Response
    {
        $xml = cache()->remember('sitemap.xml.v3', now()->addDay(), function () {
            $urls = [['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly']];

            return view('sitemap', compact('urls'))->render();
        });

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
