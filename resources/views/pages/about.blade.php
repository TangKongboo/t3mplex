@extends('layouts.app')
@section('title', 'About Us - T3MPLEX')

@section('content')
<section class="py-5 bg-light">
  <div class="container">
    <div class="row g-4 align-items-center">
      <div class="col-lg-6">
        <span class="badge rounded-pill text-bg-light border mb-3 px-3 py-2">
          T3MPLEX
        </span>
        <h1 class="fw-bold mb-3">
          {{ app()->getLocale() === 'km' ? 'អំពីពួកយើង' : 'About Us' }}
        </h1>
        <p class="lead text-secondary mb-4">
          {{ app()->getLocale() === 'km'
            ? 'យើងជាក្រុមអភិវឌ្ឍន៍ Software ដែលផ្តោតលើ Web, Mobile និង Integration ដើម្បីជួយអាជីវកម្មរីកចម្រើន។'
            : 'We are a software team focused on web, mobile, and integrations to help businesses grow.' }}
        </p>
        <div class="d-flex gap-2 flex-wrap">
          <a href="{{ route('contact') }}" class="btn btn-brand btn-lg px-4">
            {{ app()->getLocale() === 'km' ? 'ទំនាក់ទំនង' : 'Contact Us' }}
          </a>
          <a href="{{ route('services.index') }}" class="btn btn-outline-brand btn-lg px-4">
            {{ app()->getLocale() === 'km' ? 'សេវាកម្ម' : 'Our Services' }}
          </a>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="p-4 p-md-5 bg-white border rounded-4 shadow-sm">
          <div class="row g-4">
            <div class="col-6">
              <div class="mini-card">
                <div class="small text-secondary">Focus</div>
                <div class="fw-semibold">Laravel • Bootstrap</div>
              </div>
            </div>
            <div class="col-6">
              <div class="mini-card">
                <div class="small text-secondary">Work</div>
                <div class="fw-semibold">Web • Mobile • API</div>
              </div>
            </div>
            <div class="col-6">
              <div class="mini-card">
                <div class="small text-secondary">Delivery</div>
                <div class="fw-semibold">Agile</div>
              </div>
            </div>
            <div class="col-6">
              <div class="mini-card">
                <div class="small text-secondary">Support</div>
                <div class="fw-semibold">Long-term</div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="py-5 bg-white">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="p-4 border rounded-4 h-100">
          <div class="icon-box mb-2"><i class="bi bi-bullseye"></i></div>
          <h5 class="fw-semibold">
            {{ app()->getLocale() === 'km' ? 'បេសកកម្ម' : 'Mission' }}
          </h5>
          <p class="text-secondary mb-0">
            {{ app()->getLocale() === 'km'
              ? 'បង្កើតដំណោះស្រាយឌីជីថលដែលអាចប្រើបានពិត និងជួយអាជីវកម្មរីកចម្រើន។'
              : 'Build practical digital solutions that help businesses grow.' }}
          </p>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="p-4 border rounded-4 h-100">
          <div class="icon-box mb-2"><i class="bi bi-eye"></i></div>
          <h5 class="fw-semibold">
            {{ app()->getLocale() === 'km' ? 'ចក្ខុវិស័យ' : 'Vision' }}
          </h5>
          <p class="text-secondary mb-0">
            {{ app()->getLocale() === 'km'
              ? 'ក្លាយជាគូដៃបច្ចេកវិទ្យាដែលអាចទុកចិត្តបានសម្រាប់អាជីវកម្មក្នុងតំបន់។'
              : 'Be a trusted technology partner for businesses in the region.' }}
          </p>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="p-4 border rounded-4 h-100">
          <div class="icon-box mb-2"><i class="bi bi-gem"></i></div>
          <h5 class="fw-semibold">
            {{ app()->getLocale() === 'km' ? 'តម្លៃស្នូល' : 'Values' }}
          </h5>
          <p class="text-secondary mb-0">
            {{ app()->getLocale() === 'km'
              ? 'គុណភាព • ភាពច្បាស់លាស់ • ការទទួលខុសត្រូវ • ការគាំទ្រយូរអង្វែង'
              : 'Quality • Clarity • Ownership • Long-term support' }}
          </p>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection