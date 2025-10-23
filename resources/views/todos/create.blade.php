@extends('layouts.app')

@section('content')
<div class="card p-4 bg-dark text-white">
    <h3 class="fw-bold mb-3">Tambah To-Do</h3>

    <form action="{{ route('todos.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="is_done" id="is_done">
            <label class="form-check-label" for="is_done">Selesai</label>
        </div>
        <button type="submit" class="btn btn-primary btn-glow">Simpan</button>
        <a href="{{ route('todos.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
