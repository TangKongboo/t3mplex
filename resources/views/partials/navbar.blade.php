<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('home') }}">
      <span class="brand-mark">T3MPLEX</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">{{ __('nav.home') }}</a></li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Company</a>
          <ul class="dropdown-menu">
            <li><a class="nav-link ms-2 " href="{{ route('about') }}">{{ __('nav.about_us') }}</a></li>
            <li><a class="dropdown-item" href="#">Our History</a></li>
            <li><a class="dropdown-item" href="#">Leadership</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Business Solution</a>
          <ul class="dropdown-menu">
            <li><a class="nav-link" href="{{ route('solutions.index') }}">{{ __('nav.solutions') }}</a></li>
            <li><hr class="dropdown-divider"></li>

            @if(isset($navSolutions))
              @foreach($navSolutions as $s)
                <li><a class="dropdown-item" href="{{ route('solutions.show', $s->slug) }}">{{ $s->title }}</a></li>
              @endforeach
            @endif
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Our Services</a>
          <ul class="dropdown-menu">
            <li><a class="nav-link" href="{{ route('services.index') }}">{{ __('nav.services') }}</a></li>
          </ul>
        </li>

        <li class="nav-item"><a class="nav-link" href="{{ route('casestudies.index') }}">{{ __('nav.case_studies') }}</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('posts.index') }}">{{ __('nav.blogs') }}</a></li>
        <li class="nav-item"><a class="btn btn-brand" href="{{ route('contact') }}">{{ __('nav.contact') }}</a></li>
          @php($locale = app()->getLocale())

          <div class="d-flex align-items-center gap-2 ms-lg-3">
            <a class="btn btn-sm {{ $locale==='en' ? 'btn-dark' : 'btn-outline-dark' }}"
              href="{{ route('lang.switch','en') }}">English</a>
            <a class="btn btn-sm {{ $locale==='km' ? 'btn-dark' : 'btn-outline-dark' }}"
              href="{{ route('lang.switch','km') }}">ខ្មែរ</a>
          </div>
      </ul>
    </div>
  </div>
</nav>