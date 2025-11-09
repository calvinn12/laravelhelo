@extends('layouts.app')

@section('content')
  <h2>{{ $course->name }}</h2>
  <p>{{ $course->description }}</p>

  <h4 class="mt-4">Articles</h4>
  @if(count($posts))
    <div class="row">
      @foreach($posts as $post)
        <div class="col-md-6 mb-3">
          <div class="card">
            <img src="{{ $post->thumbnail }}" class="card-img-top">
            <div class="card-body">
              <h5>{{ $post->title }}</h5>
              <p>{{ Str::limit($post->content, 150) }}</p>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @else
    <p>No posts found for this course.</p>
  @endif
@endsection
