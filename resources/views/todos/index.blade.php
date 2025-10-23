@extends('layouts.app')

@section('content')
@if(session('success'))
<div class="alert alert-success text-center">{{ session('success') }}</div>
@endif

<div class="row">
@forelse($todos as $todo)
    <div class="col-md-4 mb-4">
        <div class="card p-3 {{ $todo->is_done ? 'bg-success-subtle' : 'bg-dark' }}">
            <h4 class="fw-bold">{{ $todo->title }}</h4>
            <p class="text-light">{{ $todo->description ?? 'Tidak ada keterangan' }}</p>
            <p class="small text-muted">
    @if ($todo->is_done && $todo->completed_at)
        Selesai pada {{ \Carbon\Carbon::parse($todo->completed_at)->format('d M Y H:i') }}
    @else
        Belum selesai
    @endif
</p>
            <div class="d-flex justify-content-between">
                <form action="{{ route('todos.toggle', $todo) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-sm {{ $todo->is_done ? 'btn-warning' : 'btn-success' }}">
                        {{ $todo->is_done ? 'Batalkan' : 'Selesai' }}
                    </button>
                </form>
                <form action="{{ route('todos.destroy', $todo) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
@empty
    <div class="text-center text-light">
        <h4>Ga mau nyatet apa-apa nih? 😴</h4>
        <p>Kalo ada tugas, dicatet!</p>
    </div>
@endforelse
</div>
@endsection