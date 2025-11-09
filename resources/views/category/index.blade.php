@extends('layouts.app')

@section('content')
  <h2>Categories</h2>
  <ul class="list-group">
    @foreach($categories as $category)
      <li class="list-group-item">
        <a href="{{ route('category.show', $category->id) }}">{{ $category->name }}</a>
      </li>
    @endforeach
  </ul>
@endsection
