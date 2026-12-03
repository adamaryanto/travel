@extends('layouts.admin')

@section('title', 'Ubah Kategori Paket')
@section('subtitle', 'Perbarui nama, slug, dan status kategori.')

@section('content')
<a href="{{ route('admin.categories.index') }}" class="vt-back-link"><i data-lucide="arrow-left" size="16"></i> Kembali ke Daftar</a>

<div class="card">
    <form method="POST" action="{{ route('admin.categories.update', $category) }}">
        @csrf
        @method('PUT')
        <div class="card-body">
            @include('admin.categories._form', ['category' => $category])
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary"><i data-lucide="save" size="16" class="mr-1"></i> Simpan perubahan</button>
        </div>
    </form>
</div>
@endsection
