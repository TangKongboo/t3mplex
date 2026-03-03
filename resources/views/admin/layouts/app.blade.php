<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','Admin') - T3MPLEX</title>
  @vite(['resources/js/app.js'])
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('admin.solutions.index') }}">T3MPLEX Admin</a>
    <div class="ms-auto d-flex gap-2">
      <a class="btn btn-sm btn-outline-dark" href="{{ route('home') }}">View Site</a>

      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-sm btn-dark">Logout</button>
      </form>
    </div>
  </div>
</nav>

<main class="py-4">
  <div class="container">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @yield('content')
  </div>
</main>

</body>
</html>