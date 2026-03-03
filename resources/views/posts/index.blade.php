@extends('layouts.app')
@section('title','Blogs - T3MPLEX')

@section('content')
<section class="py-5 bg-light">
  <div class="container">
    <h1 class="fw-bold mb-2">{{ app()->getLocale()==='km' ? 'អត្ថបទ' : 'Blogs' }}</h1>
    <p class="text-secondary mb-0">
      {{ app()->getLocale()==='km' ? 'គន្លឹះ និងបទពិសោធន៍អំពីបច្ចេកវិទ្យា។' : 'Insights and updates about technology.' }}
    </p>
  </div>
</section>

<section class="py-5 bg-white">
  <div class="container">
    <div class="row g-4">
      @foreach($posts as $post)
        <div class="col-md-6 col-lg-4">
          <a href="{{ route('posts.show',$post->slug) }}" class="text-decoration-none text-dark">
            <div class="card h-100 border-0 shadow-sm rounded-4 hover-lift">
              <div class="card-body p-4">
                <div class="small text-secondary mb-2">{{ optional($post->published_at)->format('M d, Y') }}</div>
                <h5 class="fw-semibold">{{ $post->title }}</h5>
                <p class="text-secondary mb-0">{{ $post->excerpt }}</p>
              </div>
            </div>
          </a>
        </div>
      @endforeach
    </div>

    <div class="mt-4">
      {{ $posts->links() }}
    </div>
  </div>
</section>
@endsection