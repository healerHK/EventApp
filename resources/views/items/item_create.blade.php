
@extends('layouts.master')

@section('title')
  Add Item
@endsection

@section('content')
  <h1>Add New Item</h1>
  <form method="POST" action="{{ url('item_create') }}">
    @csrf
    <label>Summary:</label><br>
    <input type="text" name="summary" required maxlength="80"><br><br>
    <label>Details:</label><br>
    <textarea name="details"></textarea><br><br>
    <button type="submit">Add Item</button>
  </form>
  <a href="{{ url('items') }}">Back to List</a>
@endsection