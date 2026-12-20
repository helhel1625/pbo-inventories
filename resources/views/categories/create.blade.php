@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="card shadow-sm">
    <div class="card-header fw-semibold">Tambah Kategori Baru</div>
    <div class="card-body">
        <form method="POST" action="{{ route('categories.store') }}">
            @csrf
            @include('categories._form')
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection