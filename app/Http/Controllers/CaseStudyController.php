<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;

class CaseStudyController extends Controller
{
    public function index()
    {
        $caseStudies = CaseStudy::query()
            ->where('is_active', true)
            ->latest()
            ->paginate(9);

        return view('casestudies.index', compact('caseStudies'));
    }

    public function show(string $slug)
    {
        $caseStudy = CaseStudy::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $related = CaseStudy::query()
            ->where('is_active', true)
            ->where('id', '!=', $caseStudy->id)
            ->latest()
            ->take(3)
            ->get();

        return view('casestudies.show', compact('caseStudy', 'related'));
    }
}