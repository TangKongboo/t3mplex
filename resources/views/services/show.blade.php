@extends('layouts.app')
@section('title', $service->title.' - T3MPLEX')

@section('content')
<section class="py-5 bg-light">
  <div class="container">
    <a href="{{ route('services.index') }}" class="text-decoration-none text-secondary">
      <i class="bi bi-arrow-left"></i> {{ app()->getLocale()==='km' ? 'ត្រឡប់ទៅសេវាកម្ម' : 'Back to services' }}
    </a>

    <div class="row g-4 align-items-start mt-2">
      <div class="col-lg-8">
        <h1 class="fw-bold mb-3">{{ $service->title }}</h1>
        <p class="lead text-secondary mb-0">{{ $service->excerpt }}</p>
      </div>
      <div class="col-lg-4">
        <div class="p-4 bg-white border rounded-4 shadow-sm">
          <h6 class="fw-semibold mb-3">{{ app()->getLocale()==='km' ? 'ចាប់ផ្តើមគម្រោង' : 'Start your project' }}</h6>
          <a href="{{ route('contact') }}" class="btn btn-brand w-100 mb-2">
            {{ app()->getLocale()==='km' ? 'ទំនាក់ទំនង' : 'Contact Us' }}
          </a>
          <a href="{{ route('solutions.index') }}" class="btn btn-outline-brand w-100">
            {{ app()->getLocale()==='km' ? 'ដំណោះស្រាយអាជីវកម្ម' : 'Business Solutions' }}
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5 bg-white">
  <div class="container">
    <div class="content-area">
      {!! nl2br(e($service->content ?? '')) !!}
    </div>
  </div>
</section>
@endsection