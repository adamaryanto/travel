@extends('layouts.admin')

@section('title', 'Tambah Kategori Paket')
@section('subtitle', 'Buat kategori baru untuk paket wisata.')

@section('content')
<a href="{{ route('admin.categories.index') }}" class="vt-back-link"><i data-lucide="arrow-left" size="16"></i> Kembali ke Daftar</a>

<div class="card">
    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf
        <div class="card-body">
            @include('admin.categories._form', ['category' => null])
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary"><i data-lucide="save" size="16" class="mr-1"></i> Simpan kategori</button>
        </div>
    </form>
</div>
@endsection
