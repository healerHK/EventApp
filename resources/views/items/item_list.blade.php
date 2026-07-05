@extends('layouts.master') 

@section('title')
  Item List
@endsection

@section('content')
  <a href="{{ url('item_create') }}">Add New Item</a>
  <ul>
    @foreach ($items as $item)
      <li>
        <a href="item_detail/{{ $item->id }}">
          <strong>{{ $item->summary }}</strong>
        </a>
      </li>
    @endforeach
  </ul>
@endsection
