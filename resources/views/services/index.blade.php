@extends('layouts.app')
@section('title','Services - T3MPLEX')

@section('content')
<section class="py-5 bg-light">
  <div class="container">
    <h1 class="fw-bold mb-2">{{ app()->getLocale()==='km' ? 'សេវាកម្ម' : 'Our Services' }}</h1>
    <p class="text-secondary mb-0">
      {{ app()->getLocale()==='km' ? 'ជ្រើសរើសសេវាកម្មសមស្របសម្រាប់គម្រោងរបស់អ្នក។' : 'Choose the right service for your project.' }}
    </p>
  </div>
</section>

<section class="py-5 bg-white">
  <div class="container">
    <div class="row g-4">
      @foreach($services as $service)
      <div class="col-md-6 col-lg-4">
        <a href="{{ route('services.show',$service->slug) }}" class="text-decoration-none text-dark">
          <div class="card h-100 border-0 shadow-sm rounded-4 hover-lift">
            <div class="card-body p-4">
              <div class="icon-box mb-3"><i class="{{ $service->icon ?? 'bi bi-grid' }}"></i></div>
              <h5 class="fw-semibold">{{ $service->title }}</h5>
              <p class="text-secondary mb-0">{{ $service->excerpt }}</p>
            </div>
          </div>
        </a>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endsection