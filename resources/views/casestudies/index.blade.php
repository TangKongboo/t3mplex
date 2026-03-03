@extends('layouts.app')
@section('title','Case Studies - T3MPLEX')

@section('content')
<section class="py-5 bg-light">
  <div class="container">
    <h1 class="fw-bold mb-2">{{ app()->getLocale()==='km' ? 'ករណីសិក្សា' : 'Case Studies' }}</h1>
    <p class="text-secondary mb-0">
      {{ app()->getLocale()==='km' ? 'លទ្ធផលពិតពីគម្រោងពិត។' : 'Real outcomes from real projects.' }}
    </p>
  </div>
</section>

<section class="py-5 bg-white">
  <div class="container">
    <div class="row g-4">
      @forelse($caseStudies as $cs)
        <div class="col-md-6 col-lg-4">
          <a href="{{ route('casestudies.show', $cs->slug) }}" class="text-decoration-none text-dark">
            <div class="card h-100 border-0 shadow-sm rounded-4 hover-lift">
              <div class="ratio ratio-16x9 bg-light rounded-top-4 overflow-hidden">
                @if(!empty($cs->cover_image))
                  <img src="{{ asset('storage/'.$cs->cover_image) }}" class="w-100 h-100 object-fit-cover" alt="{{ $cs->title }}">
                @else
                  <div class="w-100 h-100 d-flex align-items-center justify-content-center text-secondary">
                    Preview image
                  </div>
                @endif
              </div>
              <div class="card-body p-4">
                <h5 class="fw-semibold">{{ $cs->title }}</h5>
                <p class="text-secondary mb-0">{{ $cs->excerpt ?? '' }}</p>
              </div>
            </div>
          </a>
        </div>
      @empty
        <div class="col-12">
          <div class="alert alert-info mb-0">No case studies yet.</div>
        </div>
      @endforelse
    </div>

    <div class="mt-4">
      {{ $caseStudies->links() }}
    </div>
  </div>
</section>
@endsection