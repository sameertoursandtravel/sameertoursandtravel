<?php

namespace App\Http\Controllers;

use App\Models\Vacancy;
use Illuminate\Contracts\View\View;

class VacancyController extends Controller
{
    public function index(): View
    {
        $vacancies = Vacancy::open()->get();

        return view('pages.vacancies', [
            'vacancies' => $vacancies,
            'countries' => $vacancies->pluck('country')->unique()->values(),
            'categories' => $vacancies->pluck('category')->unique()->values(),
            'lastUpdated' => $vacancies->max('updated_at'),
        ]);
    }

    public function show(Vacancy $vacancy): View
    {
        $related = Vacancy::open()
            ->where('id', '!=', $vacancy->id)
            ->where('country', $vacancy->country)
            ->take(3)
            ->get();

        return view('pages.vacancy-show', [
            'vacancy' => $vacancy,
            'related' => $related,
        ]);
    }
}
