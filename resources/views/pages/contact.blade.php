@extends('layouts.app')
@section('title','Contact - T3MPLEX')

@section('content')
<section class="py-5 bg-light">
  <div class="container">
    <h1 class="fw-bold mb-2">{{ app()->getLocale()==='km' ? 'ទំនាក់ទំនង' : 'Contact Us' }}</h1>
    <p class="text-secondary mb-0">
      {{ app()->getLocale()==='km' ? 'ប្រាប់យើងអំពីគម្រោងរបស់អ្នក។' : 'Tell us about your project.' }}
    </p>
  </div>
</section>

<section class="py-5 bg-white">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-5">
        <div class="p-4 border rounded-4">
          <h5 class="fw-semibold mb-3">{{ app()->getLocale()==='km' ? 'ព័ត៌មានទំនាក់ទំនង' : 'Contact Info' }}</h5>
          <div class="d-flex gap-3 mb-3">
            <div class="icon-box"><i class="bi bi-geo-alt"></i></div>
            <div>
              <div class="fw-semibold">Phnom Penh</div>
              <div class="text-secondary small">Cambodia</div>
            </div>
          </div>
          <div class="d-flex gap-3 mb-3">
            <div class="icon-box"><i class="bi bi-telephone"></i></div>
            <div>
              <div class="fw-semibold">Cellcard (+855) 61 913 865 </div>
              <div class="fw-semibold">Smart (+855) 16 913 865</div>
              <div class="text-secondary small">Everyday</div>
            </div>
          </div>
          <div class="d-flex gap-3">
            <div class="icon-box"><i class="bi bi-envelope"></i></div>
            <div>
              <div class="fw-semibold">kongbootang@gmail.com</div>
              <div class="text-secondary small">We reply within 24–48h</div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="p-4 p-md-5 bg-white border rounded-4 shadow-sm">
          @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
          @endif

          <form method="POST" action="{{ route('contact.submit') }}">
            @csrf
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">{{ app()->getLocale()==='km' ? 'ឈ្មោះ' : 'Name' }}</label>
                <input class="form-control" name="name" value="{{ old('name') }}" required>
                @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-6">
                <label class="form-label">{{ app()->getLocale()==='km' ? 'លេខទូរស័ព្ទ' : 'Phone' }}</label>
                <input class="form-control" name="phone" value="{{ old('phone') }}">
                @error('phone') <div class="text-danger small">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-12">
                <label class="form-label">{{ app()->getLocale()==='km' ? 'អ៊ីមែល' : 'Email' }}</label>
                <input type="email" class="form-control" name="email" value="{{ old('email') }}" required>
                @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-12">
                <label class="form-label">{{ app()->getLocale()==='km' ? 'ប្រធានបទ' : 'Subject' }}</label>
                <input class="form-control" name="subject" value="{{ old('subject') }}">
                @error('subject') <div class="text-danger small">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-12">
                <label class="form-label">{{ app()->getLocale()==='km' ? 'សារ' : 'Message' }}</label>
                <textarea class="form-control" name="message" rows="5" required>{{ old('message') }}</textarea>
                @error('message') <div class="text-danger small">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-12 d-grid">
                <button class="btn btn-brand btn-lg">
                  {{ app()->getLocale()==='km' ? 'ផ្ញើសារ' : 'Send Message' }}
                </button>
              </div>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</section>
@endsection