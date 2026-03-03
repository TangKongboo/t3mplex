@extends('layouts.app')
@section('title','Business Solutions - T3MPLEX')

@section('content')
<section class="py-5 bg-light">
  <div class="container">
    <h1 class="fw-bold mb-2">{{ app()->getLocale()==='km' ? 'ដំណោះស្រាយអាជីវកម្ម' : 'Business Solutions' }}</h1>
    <p class="text-secondary mb-0">
      {{ app()->getLocale()==='km'
          ? 'ដំណោះស្រាយរួចរាល់ អាចកែតម្រូវតាមដំណើរការអាជីវកម្មរបស់អ្នក។'
          : 'Ready-to-use solutions customized for your workflow.' }}
    </p>
  </div>
</section>

<section class="py-5 bg-white">
  <div class="container">
    <div class="row g-4">
      @forelse($solutions as $solution)
        <div class="col-md-6 col-lg-4">
          <a href="{{ route('solutions.show', $solution->slug) }}" class="text-decoration-none text-dark">
            <div class="card h-100 border-0 shadow-sm rounded-4 hover-lift">
              <div class="card-body p-4">
                <div class="icon-box mb-3">
                  <i class="{{ $solution->icon ?? 'bi bi-layers' }}"></i>
                </div>
                <h5 class="fw-semibold">{{ $solution->title }}</h5>
                <p class="text-secondary mb-0">
                  {{ $solution->excerpt ?? (app()->getLocale()==='km' ? 'ពិពណ៌នាខ្លីអំពីដំណោះស្រាយនេះ។' : 'Short description for this solution.') }}
                </p>
              </div>
              <div class="card-footer bg-transparent border-0 px-4 pb-4 pt-0">
                <span class="small brand-link fw-semibold">
                  {{ app()->getLocale()==='km' ? 'មើលបន្ថែម' : 'Explore' }} <i class="bi bi-arrow-right"></i>
                </span>
              </div>
            </div>
          </a>
        </div>
      @empty
        <div class="col-12">
          <div class="alert alert-info mb-0">
            {{ app()->getLocale()==='km' ? 'មិនទាន់មានដំណោះស្រាយទេ។' : 'No solutions yet.' }}
          </div>
        </div>
      @endforelse
    </div>
  </div>
</section>

{{-- CTA BAND --}}
<section class="py-5 brand-band text-dark">
  <div class="container">
    <div class="row align-items-center g-3">
      <div class="col-lg-8">
        <h2 class="fw-bold mb-1">{{ app()->getLocale()==='km' ? 'ចង់ប្រើដំណោះស្រាយមួយសម្រាប់អាជីវកម្មរបស់អ្នក?' : 'Want a solution tailored to your business?' }}</h2>
        <p class="mb-0 opacity-75">{{ app()->getLocale()==='km' ? 'ប្រាប់យើងអំពីគោលដៅ—យើងនឹងផ្តល់ផែនការ និងថវិកា។' : 'Tell us your goals — we’ll propose a plan and budget.' }}</p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a href="{{ route('contact') }}" class="btn btn-dark btn-lg px-4">
          {{ app()->getLocale()==='km' ? 'ទំនាក់ទំនង' : 'Contact Us' }}
        </a>
      </div>
    </div>
  </div>
</section>
@endsection