@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="card shadow-sm">
    <div class="card-header fw-semibold">Edit Kategori: {{ $category->name }}</div>
    <div class="card-body">
        <form method="POST" action="{{ route('categories.update', $category->id) }}">
            @csrf
            @method('PUT')
            @include('categories._form')
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection