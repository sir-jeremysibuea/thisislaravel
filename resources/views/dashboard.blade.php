@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
.card {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.card:hover {
  transform: translateY(-3px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
</style>
<div class="container-fluid py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Selamat datang, {{ Auth::user()->name }} 👋</h2>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-danger btn-sm">Logout</button>
    </form>
  </div>

  <div class="row">
    <div class="col-md-4">
      <div class="card p-3 mb-3 shadow-sm border-0">
        <h6 class="text-muted">Users</h6>
        <p class="display-6 fw-bold text-primary">123</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-3 mb-3 shadow-sm border-0">
        <h6 class="text-muted">Posts</h6>
        <p class="display-6 fw-bold text-success">27</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-3 mb-3 shadow-sm border-0">
        <h6 class="text-muted">Revenue</h6>
        <p class="display-6 fw-bold text-warning">$4,500</p>
      </div>
    </div>
  </div>

  <div class="text-center mt-4">
    <a href="{{ route('home') }}" class="btn btn-outline-secondary">⬅️ Kembali ke Home</a>
  </div>
</div>
@endsection
