@extends('layouts.app')
@section('title', 'T3MPLEX')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
{{-- HERO --}}
<section class="hero-t3mplex position-relative overflow-hidden">
  <div class="container py-5">
    <div class="row align-items-center g-4">
      <div class="col-lg-6">
        <span class="badge rounded-pill text-bg-light border mb-3 px-3 py-2">
          {{ __('home.badge') }}
        </span>

        <h1 class="display-5 fw-bold lh-sm mb-3">
          {{ __('home.hero_title') }}
        </h1>

        <p class="lead text-secondary mb-4">
          {{ __('home.hero_sub') }}
        </p>

        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('contact') }}" class="btn btn-brand btn-lg px-4">
            {{ __('home.cta_primary') }}
          </a>
          <a href="{{ route('services.index') }}" class="btn btn-outline-brand btn-lg px-4">
            {{ __('home.cta_secondary') }}
          </a>
        </div>

        <div class="d-flex gap-4 mt-4 small text-secondary flex-wrap">
          <div><span class="fw-semibold text-dark">10+</span> {{ __('home.stats_1') }}</div>
          <div><span class="fw-semibold text-dark">5+</span> {{ __('home.stats_2') }}</div>
          <div><span class="fw-semibold text-dark">99%</span> {{ __('home.stats_3') }}</div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="hero-media shadow-sm border rounded-4 overflow-hidden bg-white">
          <div class="ratio ratio-16x9 bg-dark">
            {{-- Replace this with your own image --}}
            <img
              src="{{ asset('images/hero-t3mplex.jpg') }}"
              alt="T3MPLEX hero"
              class="w-100 h-100 object-fit-cover"
              onerror="this.style.display='none'; this.parentElement.classList.add('hero-fallback');"
            />
            <div class="hero-fallback-layer d-none align-items-center justify-content-center text-white p-4">
              <div class="text-center">
                <div class="display-6 fw-bold">T3MPLEX</div>
                <div class="opacity-75">Web • Mobile • Integration</div>
              </div>
            </div>
          </div>

          <div class="p-4">
            <div class="d-flex gap-3 align-items-center flex-wrap">
              <span class="pill">Laravel</span>
              <span class="pill">Bootstrap</span>
              <span class="pill">API Integrations</span>
              <span class="pill">UI/UX</span>
              <span class="pill">QA</span>
            </div>
          </div>
        </div>

        <div class="d-flex gap-3 mt-3">
          <div class="mini-card flex-fill">
            <div class="small text-secondary">Delivery</div>
            <div class="fw-semibold">Agile + Weekly Updates</div>
          </div>
          <div class="mini-card flex-fill">
            <div class="small text-secondary">Support</div>
            <div class="fw-semibold">Maintenance & Monitoring</div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <div class="blur-blob blob-1"></div>
  <div class="blur-blob blob-2"></div>
</section>


{{-- SERVICES --}}
<section class="py-5 bg-light">
  <div class="container">
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-4">
      <div>
        <h2 class="fw-bold mb-1">{{ __('home.services_title') }}</h2>
        <p class="text-secondary mb-0">{{ __('home.services_sub') }}</p>
      </div>
      <a href="{{ route('services.index') }}" class="btn btn-outline-brand">View all</a>
    </div>

    <div class="row g-4">
      @forelse($services as $service)
        <div class="col-md-6 col-lg-4">
          <a href="{{ route('services.show', $service->slug) }}" class="text-decoration-none text-dark">
            <div class="card h-100 border-0 shadow-sm rounded-4 hover-lift">
              <div class="card-body p-4">
                <div class="icon-box mb-3">
                  <i class="{{ $service->icon ?? 'bi bi-grid' }}"></i>
                </div>
                <h5 class="fw-semibold">{{ $service->title }}</h5>
                <p class="text-secondary mb-0">
                  {{ $service->excerpt ?? 'High-quality delivery with clear scope, timeline, and support.' }}
                </p>
              </div>
              <div class="card-footer bg-transparent border-0 px-4 pb-4 pt-0">
                <span class="small brand-link fw-semibold">
                  Learn more <i class="bi bi-arrow-right"></i>
                </span>
              </div>
            </div>
          </a>
        </div>
      @empty
        <div class="col-12"><div class="alert alert-info mb-0">No services yet.</div></div>
      @endforelse
    </div>
  </div>
</section>


{{-- SOLUTIONS --}}
<section class="py-5 bg-white">
  <div class="container">
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-4">
      <div>
        <h2 class="fw-bold mb-1">{{ __('home.solutions_title') }}</h2>
        <p class="text-secondary mb-0">{{ __('home.solutions_sub') }}</p>
      </div>
      <a href="{{ route('solutions.index') }}" class="btn btn-outline-brand">View all</a>
    </div>

    <div class="row g-4">
      @forelse($solutions as $solution)
        <div class="col-md-6 col-lg-4">
          <a href="{{ route('solutions.show', $solution->slug) }}" class="text-decoration-none text-dark">
            <div class="p-4 border rounded-4 h-100 hover-lift">
              <h5 class="fw-semibold mb-2">{{ $solution->title }}</h5>
              <p class="text-secondary mb-3">
                {{ $solution->excerpt ?? 'A flexible solution tailored to your business needs.' }}
              </p>
              <span class="small brand-link fw-semibold">
                Explore <i class="bi bi-arrow-right"></i>
              </span>
            </div>
          </a>
        </div>
      @empty
        <div class="col-12"><div class="alert alert-info mb-0">No solutions yet.</div></div>
      @endforelse
    </div>
  </div>
</section>


{{-- WHY US --}}
<section class="py-5 bg-light">
  <div class="container">
    <div class="row g-4 align-items-center">
      <div class="col-lg-5">
        <h2 class="fw-bold mb-3">{{ __('home.why_title') }}</h2>
        <p class="text-secondary mb-4">{{ __('home.why_sub') }}</p>
        <a href="{{ route('contact') }}" class="btn btn-brand">{{ __('home.cta_primary') }}</a>
      </div>

      <div class="col-lg-7">
        <div class="row g-4">
          <div class="col-md-6">
            <div class="p-4 bg-white border rounded-4 h-100">
              <div class="icon-box mb-2"><i class="bi bi-shield-check"></i></div>
              <h6 class="fw-semibold">Quality & Testing</h6>
              <p class="text-secondary mb-0">QA-first process with review, testing, and stability checks.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="p-4 bg-white border rounded-4 h-100">
              <div class="icon-box mb-2"><i class="bi bi-lightning-charge"></i></div>
              <h6 class="fw-semibold">Fast Delivery</h6>
              <p class="text-secondary mb-0">Agile planning and weekly updates so you always see progress.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="p-4 bg-white border rounded-4 h-100">
              <div class="icon-box mb-2"><i class="bi bi-gear"></i></div>
              <h6 class="fw-semibold">Integration</h6>
              <p class="text-secondary mb-0">Payments, CRM/ERP, messaging, maps, IoT — integrated cleanly.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="p-4 bg-white border rounded-4 h-100">
              <div class="icon-box mb-2"><i class="bi bi-people"></i></div>
              <h6 class="fw-semibold">Long-term Support</h6>
              <p class="text-secondary mb-0">Maintenance, monitoring, and improvements after launch.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


{{-- CASE STUDIES --}}
<section class="py-5 bg-white">
  <div class="container">
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-4">
      <div>
        <h2 class="fw-bold mb-1">{{ __('home.cs_title') }}</h2>
        <p class="text-secondary mb-0">{{ __('home.cs_sub') }}</p>
      </div>
      <a href="{{ route('casestudies.index') }}" class="btn btn-outline-brand">View all</a>
    </div>

    <div class="row g-4">
      @forelse($caseStudies as $cs)
        <div class="col-md-6 col-lg-4">
          <a href="{{ route('casestudies.show', $cs->slug) }}" class="text-decoration-none text-dark">
            <div class="card h-100 border-0 shadow-sm rounded-4 hover-lift">
              <div class="ratio ratio-16x9 rounded-top-4 overflow-hidden bg-light">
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
                <p class="text-secondary mb-0">{{ $cs->excerpt ?? 'Short summary of the challenge, solution, and result.' }}</p>
              </div>
            </div>
          </a>
        </div>
      @empty
        <div class="col-12"><div class="alert alert-info mb-0">No case studies yet.</div></div>
      @endforelse
    </div>
  </div>
</section>


{{-- BLOG --}}
<section class="py-5 bg-light">
  <div class="container">
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-4">
      <div>
        <h2 class="fw-bold mb-1">{{ __('home.blog_title') }}</h2>
        <p class="text-secondary mb-0">{{ __('home.blog_sub') }}</p>
      </div>
      <a href="{{ route('posts.index') }}" class="btn btn-outline-brand">View all</a>
    </div>

    <div class="row g-4">
      @forelse($posts as $post)
        <div class="col-md-6 col-lg-4">
          <a href="{{ route('posts.show', $post->slug) }}" class="text-decoration-none text-dark">
            <div class="card h-100 border-0 shadow-sm rounded-4 hover-lift">
              <div class="card-body p-4">
                <div class="small text-secondary mb-2">
                  {{ optional($post->published_at)->format('M d, Y') ?? 'Draft' }}
                </div>
                <h5 class="fw-semibold">{{ $post->title }}</h5>
                <p class="text-secondary mb-0">{{ $post->excerpt ?? 'Short intro for the blog post.' }}</p>
              </div>
              <div class="card-footer bg-transparent border-0 px-4 pb-4 pt-0">
                <span class="small brand-link fw-semibold">
                  Read more <i class="bi bi-arrow-right"></i>
                </span>
              </div>
            </div>
          </a>
        </div>
      @empty
        <div class="col-12"><div class="alert alert-info mb-0">No posts yet.</div></div>
      @endforelse
    </div>
  </div>
</section>


{{-- CTA BAND --}}
<section class="py-5 brand-band text-dark">
  <div class="container">
    <div class="row align-items-center g-3">
      <div class="col-lg-8">
        <h2 class="fw-bold mb-1">{{ __('home.cta_band_title') }}</h2>
        <p class="mb-0 opacity-75">{{ __('home.cta_band_sub') }}</p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a href="{{ route('contact') }}" class="btn btn-dark btn-lg px-4">{{ __('home.cta_band_btn') }}</a>
      </div>
    </div>
  </div>
</section>

@endsection