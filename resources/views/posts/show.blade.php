@extends('layouts.app')
@section('title', $post->title.' - T3MPLEX')

@section('content')
<section class="py-5 bg-light">
  <div class="container">
    <a href="{{ route('posts.index') }}" class="text-decoration-none text-secondary">
      <i class="bi bi-arrow-left"></i> {{ app()->getLocale()==='km' ? 'ត្រឡប់ទៅអត្ថបទ' : 'Back to blogs' }}
    </a>

    <div class="mt-3">
      <div class="small text-secondary mb-2">{{ optional($post->published_at)->format('M d, Y') }}</div>
      <h1 class="fw-bold mb-3">{{ $post->title }}</h1>
      <p class="lead text-secondary mb-0">{{ $post->excerpt }}</p>
    </div>
  </div>
</section>

<section class="py-5 bg-white">
  <div class="container">
    <article class="content-area">
      {!! $post->content !!}
    </article>
  </div>
</section>
@endsection