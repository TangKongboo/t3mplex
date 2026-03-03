@extends('layouts.app')
@section('title', $caseStudy->title.' - T3MPLEX')

@section('content')
<section class="py-5 bg-light">
  <div class="container">
    <a href="{{ route('casestudies.index') }}" class="text-decoration-none text-secondary">
      <i class="bi bi-arrow-left"></i> {{ app()->getLocale()==='km' ? 'ត្រឡប់ទៅករណីសិក្សា' : 'Back to case studies' }}
    </a>

    <div class="mt-3">
      <h1 class="fw-bold mb-2">{{ $caseStudy->title }}</h1>
      <p class="lead text-secondary mb-0">{{ $caseStudy->excerpt ?? '' }}</p>
    </div>
  </div>
</section>

<section class="py-5 bg-white">
  <div class="container">
    @if(!empty($caseStudy->cover_image))
      <div class="ratio ratio-16x9 rounded-4 overflow-hidden bg-light mb-4">
        <img src="{{ asset('storage/'.$caseStudy->cover_image) }}" class="w-100 h-100 object-fit-cover" alt="{{ $caseStudy->title }}">
      </div>
    @endif

    <article class="content-area">
      {!! $caseStudy->content ?? '' !!}
    </article>
  </div>
</section>

@if(isset($related) && $related->count())
<section class="py-5 bg-light">
  <div class="container">
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-4">
      <div>
        <h2 class="fw-bold mb-1">{{ app()->getLocale()==='km' ? 'ផ្សេងទៀត' : 'Related' }}</h2>
        <p class="text-secondary mb-0">{{ app()->getLocale()==='km' ? 'មើលករណីសិក្សាផ្សេងទៀត។' : 'Explore more case studies.' }}</p>
      </div>
    </div>

    <div class="row g-4">
      @foreach($related as $cs)
        <div class="col-md-6 col-lg-4">
          <a href="{{ route('casestudies.show', $cs->slug) }}" class="text-decoration-none text-dark">
            <div class="card h-100 border-0 shadow-sm rounded-4 hover-lift">
              <div class="card-body p-4">
                <h5 class="fw-semibold">{{ $cs->title }}</h5>
                <p class="text-secondary mb-0">{{ $cs->excerpt ?? '' }}</p>
              </div>
            </div>
          </a>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif
@endsection