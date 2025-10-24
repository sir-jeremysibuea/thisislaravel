@extends('layouts.app')

@section('title', 'Home - SimpleApp')

@section('content')
  <div class="text-center py-5">
    <h1>Selamat datang di SimpleApp</h1>
    <a href="{{ route('dashboard') }}" class="btn btn-primary">Buka Dashboard</a>
  </div>
@endsection
