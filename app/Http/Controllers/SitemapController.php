<?php

namespace App\Http\Controllers;

use App\Models\Vacancy;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $static = [
            ['route' => 'home', 'priority' => '1.0'],
            ['route' => 'about', 'priority' => '0.7'],
            ['route' => 'services', 'priority' => '0.8'],
            ['route' => 'vacancies', 'priority' => '0.9'],
            ['route' => 'success-stories', 'priority' => '0.6'],
            ['route' => 'contact', 'priority' => '0.8'],
            ['route' => 'privacy', 'priority' => '0.2'],
            ['route' => 'terms', 'priority' => '0.2'],
            ['route' => 'disclaimer', 'priority' => '0.2'],
            ['route' => 'fees', 'priority' => '0.2'],
        ];

        $vacancies = Vacancy::open()->get(['slug', 'updated_at']);

        $xml = view('sitemap', [
            'static' => $static,
            'vacancies' => $vacancies,
        ])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
