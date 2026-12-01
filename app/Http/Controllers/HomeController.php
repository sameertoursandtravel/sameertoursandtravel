<?php

namespace App\Http\Controllers;

use App\Models\Vacancy;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $open = Vacancy::open()->get();

        return view('pages.home', [
            'featured' => $open->where('is_featured', true)->take(6)->values(),
            'openCount' => $open->count(),
            'lastUpdated' => $open->max('updated_at'),
        ]);
    }
}
