<?php

namespace App\Http\Controllers;

use App\Models\Solution;
use Illuminate\Http\Request;

class SolutionController extends Controller
{
    public function index()
    {
        $solutions = Solution::query()
            ->where('is_active', true)
            ->orderBy('title')
            ->get();

        return view('solutions.index', compact('solutions'));
    }

    public function show(string $slug)
    {
        $solution = Solution::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Optional: show a few related items (same list, excluding current)
        $related = Solution::query()
            ->where('is_active', true)
            ->where('id', '!=', $solution->id)
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('solutions.show', compact('solution', 'related'));
    }
}