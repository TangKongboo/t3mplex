@extends('admin.layouts.app')
@section('title','Solutions')

@section('content')
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h1 class="h3 fw-bold mb-1">Solutions</h1>
    <div class="text-secondary small">Manage business solutions shown on the website.</div>
  </div>
  <a href="{{ route('admin.solutions.create') }}" class="btn btn-primary">
    <i class="bi bi-plus-lg"></i> New Solution
  </a>
</div>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th style="width:72px;">Image</th>
          <th>Title</th>
          <th>Slug</th>
          <th>Status</th>
          <th class="text-end" style="width:180px;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($solutions as $s)
          <tr>
            <td>
              @if($s->cover_image ?? null)
                <img src="{{ asset('storage/'.$s->cover_image) }}" class="rounded" style="width:56px;height:40px;object-fit:cover;">
              @else
                <div class="bg-secondary bg-opacity-10 rounded d-flex align-items-center justify-content-center"
                     style="width:56px;height:40px;">
                  <i class="bi bi-image text-secondary"></i>
                </div>
              @endif
            </td>
            <td class="fw-semibold">{{ $s->title }}</td>
            <td class="text-secondary">{{ $s->slug }}</td>
            <td>
              @if($s->is_active)
                <span class="badge text-bg-success">Active</span>
              @else
                <span class="badge text-bg-secondary">Hidden</span>
              @endif
            </td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-dark" href="{{ route('solutions.show',$s->slug) }}" target="_blank">
                View
              </a>
              <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.solutions.edit',$s) }}">
                Edit
              </a>
              <form class="d-inline" method="POST" action="{{ route('admin.solutions.destroy',$s) }}"
                    onsubmit="return confirm('Delete this solution?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Delete</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="text-center text-secondary py-4">No solutions yet.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div class="mt-3">
  {{ $solutions->links() }}
</div>
@endsection