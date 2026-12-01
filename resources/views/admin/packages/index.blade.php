@extends('layouts.admin')

@section('title', 'Kelola Paket')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Paket wisata</h3>
        <div class="card-tools">
            <a href="{{ route('admin.packages.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus mr-1"></i> Tambah paket</a>
        </div>
    </div>
    <div class="card-body p-0">
        @if ($packages->isEmpty())
            <div class="p-4 text-muted">Belum ada paket. <a href="{{ route('admin.packages.create') }}">Tambah paket pertama</a>.</div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Paket</th>
                            <th>Lokasi</th>
                            <th>Durasi</th>
                            <th>Harga / orang</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($packages as $package)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if ($package->image_url)
                                            <img src="{{ $package->image_url }}" alt="{{ $package->name }}" class="admin-thumb mr-3">
                                        @else
                                            <span class="admin-thumb-empty mr-3"><i class="far fa-image"></i></span>
                                        @endif
                                        <span class="admin-name">{{ $package->name }}</span>
                                    </div>
                                </td>
                                <td>{{ $package->location }}, {{ $package->country }}</td>
                                <td>{{ $package->duration_days }} hari</td>
                                <td>
                                    @if ($package->price_per_person)
                                        Rp {{ number_format($package->price_per_person, 0, ',', '.') }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    @if ($package->is_active)
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    <a href="{{ route('admin.packages.edit', $package) }}" class="btn btn-sm btn-outline-secondary" title="Ubah" aria-label="Ubah"><i class="fas fa-pen"></i></a>
                                    <form method="POST" action="{{ route('admin.packages.destroy', $package) }}" class="d-inline" onsubmit="return confirm('Hapus paket {{ $package->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus" aria-label="Hapus"><i class="fas fa-trash"></i></button>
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
