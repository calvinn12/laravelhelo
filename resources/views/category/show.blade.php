@extends('layouts.app')

@section('content')
  <h2>{{ $category->name }}</h2>
  <p>{{ $category->description }}</p>

  <h4 class="mt-4">Courses</h4>
  @if(count($courses))
    <ul class="list-group">
      @foreach($courses as $course)
        <li class="list-group-item">
          <a href="{{ route('course.show', $course->id) }}">{{ $course->name }}</a>
        </li>
      @endforeach
    </ul>
  @else
    <p>No courses available for this category.</p>
  @endif
@endsection
