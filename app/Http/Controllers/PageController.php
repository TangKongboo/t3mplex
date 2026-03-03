<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Solution;
use App\Models\CaseStudy;
use App\Models\Post;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'services'    => Service::where('is_active', true)->latest()->take(6)->get(),
            'solutions'   => Solution::where('is_active', true)->latest()->take(6)->get(),
            'caseStudies' => CaseStudy::where('is_active', true)->latest()->take(3)->get(),
            'posts'       => Post::where('is_published', true)->orderByDesc('published_at')->take(3)->get(),
        ]);
    }
}