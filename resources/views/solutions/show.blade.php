@extends('layouts.app')
@section('title', $solution->title.' - T3MPLEX')

@section('content')
<section class="py-5 bg-light">
  <div class="container">
    <a href="{{ route('solutions.index') }}" class="text-decoration-none text-secondary">
      <i class="bi bi-arrow-left"></i>
      {{ app()->getLocale()==='km' ? 'ត្រឡប់ទៅដំណោះស្រាយ' : 'Back to solutions' }}
    </a>

    <div class="row g-4 align-items-start mt-2">
      <div class="col-lg-8">
        <div class="d-flex align-items-center gap-3 mb-2">
          <div class="icon-box"><i class="{{ $solution->icon ?? 'bi bi-layers' }}"></i></div>
          <h1 class="fw-bold mb-0">{{ $solution->title }}</h1>
        </div>

        <p class="lead text-secondary mb-0">
          {{ $solution->excerpt ?? (app()->getLocale()==='km' ? 'ពិពណ៌នាខ្លីអំពីដំណោះស្រាយនេះ។' : 'Short description for this solution.') }}
        </p>
      </div>

      <div class="col-lg-4">
        <div class="p-4 bg-white border rounded-4 shadow-sm">
          <h6 class="fw-semibold mb-3">
            {{ app()->getLocale()==='km' ? 'ទទួលបានការបង្ហាញ Demo' : 'Request a demo' }}
          </h6>

          <div class="small text-secondary mb-3">
            {{ app()->getLocale()==='km'
              ? 'យើងអាចបង្ហាញ Demo និងពិភាក្សាអំពីការកែតម្រូវតាមអាជីវកម្មរបស់អ្នក។'
              : 'We can show a demo and discuss customization for your workflow.' }}
          </div>

          <a href="{{ route('contact') }}" class="btn btn-brand w-100 mb-2">
            {{ app()->getLocale()==='km' ? 'ទំនាក់ទំនង' : 'Contact Us' }}
          </a>

          <a href="{{ route('services.index') }}" class="btn btn-outline-brand w-100">
            {{ app()->getLocale()==='km' ? 'មើលសេវាកម្ម' : 'View Services' }}
          </a>
        </div>

        <div class="mini-card mt-3">
          <div class="small text-secondary">{{ app()->getLocale()==='km' ? 'Technology' : 'Technology' }}</div>
          <div class="fw-semibold">Laravel • Bootstrap • API</div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5 bg-white">
  <div class="container">
    @if(!empty($solution->content))
      <div class="content-area">
        {!! $solution->content !!}
      </div>
    @else
      <div class="alert alert-info mb-0">
        {{ app()->getLocale()==='km' ? 'មិនទាន់មានមាតិកាទេ។ សូមបន្ថែម content ក្នុង admin។' : 'No content yet. Add content in admin.' }}
      </div>
    @endif
  </div>
</section>

@if(isset($related) && $related->count())
<section class="py-5 bg-light">
  <div class="container">
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-4">
      <div>
        <h2 class="fw-bold mb-1">{{ app()->getLocale()==='km' ? 'ដំណោះស្រាយផ្សេងទៀត' : 'More Solutions' }}</h2>
        <p class="text-secondary mb-0">{{ app()->getLocale()==='km' ? 'ស្វែងរកដំណោះស្រាយផ្សេងទៀតសម្រាប់អាជីវកម្ម។' : 'Explore other options for your business.' }}</p>
      </div>
      <a href="{{ route('solutions.index') }}" class="btn btn-outline-brand">
        {{ app()->getLocale()==='km' ? 'មើលទាំងអស់' : 'View all' }}
      </a>
    </div>

    <div class="row g-4">
      @foreach($related as $item)
        <div class="col-md-6 col-lg-4">
          <a href="{{ route('solutions.show', $item->slug) }}" class="text-decoration-none text-dark">
            <div class="card h-100 border-0 shadow-sm rounded-4 hover-lift">
              <div class="card-body p-4">
                <div class="icon-box mb-3"><i class="{{ $item->icon ?? 'bi bi-layers' }}"></i></div>
                <h5 class="fw-semibold">{{ $item->title }}</h5>
                <p class="text-secondary mb-0">{{ $item->excerpt ?? '' }}</p>
              </div>
              <div class="card-footer bg-transparent border-0 px-4 pb-4 pt-0">
                <span class="small brand-link fw-semibold">
                  {{ app()->getLocale()==='km' ? 'មើលបន្ថែម' : 'Explore' }} <i class="bi bi-arrow-right"></i>
                </span>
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