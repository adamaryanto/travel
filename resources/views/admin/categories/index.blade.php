@extends('layouts.admin')

@section('title', 'Kategori Paket')
@section('subtitle', 'Atur kategori paket yang tampil di landing page dan form paket.')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title mb-0">Daftar kategori paket</h3>
        <div class="card-tools ml-auto">
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary"><i data-lucide="plus" size="16" class="mr-1"></i> Tambah kategori</a>
        </div>
    </div>
    <div class="card-body p-0">
        @if ($categories->isEmpty())
            <div class="p-4 text-muted">Belum ada kategori. <a href="{{ route('admin.categories.create') }}">Tambah kategori pertama</a>.</div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Slug</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td>
                                    <div class="admin-name">{{ $category->name }}</div>
                                    @if ($category->description)
                                        <div class="admin-sub">{{ $category->description }}</div>
                                    @endif
                                </td>
                                <td>{{ $category->slug }}</td>
                                <td>
                                    @if ($category->is_active)
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-nowrap text-right">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline ml-1" data-confirm="Hapus kategori {{ $category->name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
