
@extends('layouts.master') 

@section('title')
  Item Detail
@endsection

@section('content')
  <h1>{{ $item->summary }}</h1>
  <p>{{ $item->details }}</p>
  <a href="{{ url('/test') }}">Back to Home</a>
@endsection