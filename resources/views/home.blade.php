@extends('layouts.app')

@section('content')
<div class="text-center mb-5">
  <h2 class="fw-bold mb-3">Latest Articles</h2>
  <p class="text-muted">Explore the latest topics in Data Science, Network Security, and more!</p>
</div>

<div class="row justify-content-center">
  @foreach($posts as $post)
    <div class="col-md-10 mb-4">
      <div class="card shadow-sm border-0 overflow-hidden">
        <div class="row g-0 align-items-center">
          <div class="col-md-4">
            <img src="{{ $post->thumbnail ?? 'https://source.unsplash.com/800x500/?data,technology,computer' }}" class="img-fluid rounded-start" alt="Article Image">
          </div>
          <div class="col-md-8">
            <div class="card-body">
              <h5 class="card-title fw-semibold">{{ $post->title }}</h5>
              <small class="text-muted">
                📅 {{ $post->created_at->format('d M Y') }} | ✍️ {{ $post->writer->name ?? 'Unknown' }}
              </small>
              <p class="card-text mt-2">{{ Str::limit($post->content, 150) }}</p>
              <a href="{{ route('course.show', $post->course_id) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">Read More</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  @endforeach
</div>
@endsection
