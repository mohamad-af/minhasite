<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScholarshipController extends Controller
{
    public function index(Request $request): View
    {
        $scholarships = Scholarship::query()
            ->published()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q')->toString().'%';
                $query->where(function ($inner) use ($term) {
                    $inner->where('title', 'like', $term)
                        ->orWhere('organization', 'like', $term)
                        ->orWhere('country', 'like', $term)
                        ->orWhere('excerpt', 'like', $term);
                });
            })
            ->when($request->filled('country'), fn ($query) => $query->where('country', $request->string('country')))
            ->when($request->filled('degree_level'), fn ($query) => $query->where('degree_level', $request->string('degree_level')))
            ->when($request->filled('funding_type'), fn ($query) => $query->where('funding_type', $request->string('funding_type')))
            ->when($request->boolean('open_only'), fn ($query) => $query->open())
            ->latest()
            ->paginate(9, Scholarship::CARD_COLUMNS)
            ->withQueryString();

        $countries = Scholarship::query()
            ->published()
            ->select('country')
            ->distinct()
            ->orderBy('country')
            ->pluck('country');

        return view('scholarships.index', [
            'scholarships' => $scholarships,
            'countries' => $countries,
            'degreeLevels' => Scholarship::DEGREE_LEVELS,
            'fundingTypes' => Scholarship::FUNDING_TYPES,
        ]);
    }

    public function show(Scholarship $scholarship): View
    {
        abort_unless($scholarship->is_published, 404);

        $related = Scholarship::query()
            ->published()
            ->where('id', '!=', $scholarship->id)
            ->where(function ($query) use ($scholarship) {
                $query->where('country', $scholarship->country)
                    ->orWhere('degree_level', $scholarship->degree_level);
            })
            ->latest()
            ->take(3)
            ->get(Scholarship::CARD_COLUMNS);

        return view('scholarships.show', compact('scholarship', 'related'));
    }
}
