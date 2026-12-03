@extends('layouts.admin')

@section('title', 'Kelola Paket')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Paket wisata</h3>
        <div class="card-tools">
            <a href="{{ route('admin.packages.create') }}" class="btn btn-primary btn-sm"><i data-lucide="plus" size="16" class="mr-1"></i> Tambah paket</a>
        </div>
    </div>
    <div class="card-body p-0">
        @if ($packages->isEmpty())
            <div class="p-4 text-muted">Belum ada paket. <a href="{{ route('admin.packages.create') }}">Tambah paket pertama</a>.</div>
        @else
            <div class="hidden md:block table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Paket</th>
                            <th>Lokasi</th>
                            <th>Kategori</th>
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
                                            <span class="admin-thumb-empty mr-3"><i data-lucide="image" size="18"></i></span>
                                        @endif
                                        <span class="admin-name">{{ $package->name }}</span>
                                    </div>
                                </td>
                                <td>{{ $package->location }}, {{ $package->country }}</td>
                                <td>{{ $package->categoryLabel() }}</td>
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
                                    <div class="d-flex align-items-center" style="gap: 6px;">
                                        <a href="{{ route('admin.packages.edit', $package) }}" class="btn btn-sm btn-outline-secondary" title="Ubah" aria-label="Ubah"><i data-lucide="pencil" size="15"></i></a>
                                        <form method="POST" action="{{ route('admin.packages.toggle', $package) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm {{ $package->is_active ? 'btn-secondary' : 'btn-primary' }}" title="{{ $package->is_active ? 'Nonaktifkan' : 'Aktifkan' }}" aria-label="{{ $package->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"><i data-lucide="{{ $package->is_active ? 'eye-off' : 'eye' }}" size="15"></i></button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.packages.destroy', $package) }}" class="d-inline" data-confirm="Hapus paket {{ $package->name }}?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus" aria-label="Hapus"><i data-lucide="trash-2" size="15"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="block md:hidden p-4 space-y-3">
                @foreach ($packages as $package)
                    <div class="rounded-2xl border border-[#e5ebe8] bg-white p-4" style="border: 1px solid #e5ebe8;">
                        <div class="flex items-start gap-3">
                            @if ($package->image_url)
                                <img src="{{ $package->image_url }}" alt="{{ $package->name }}" class="admin-thumb" style="width: 64px; height: 64px;">
                            @else
                                <span class="admin-thumb-empty" style="width: 64px; height: 64px;"><i data-lucide="image" size="20"></i></span>
                            @endif
                            <div class="min-w-0 flex-1">
                                <p class="admin-name" style="word-break: break-word;">{{ $package->name }}</p>
                                <p class="admin-sub">{{ $package->location }}, {{ $package->country }}</p>
                                <p class="mt-1 text-xs text-[#6b7c7a]">{{ $package->categoryLabel() }} · {{ $package->duration_days }} hari</p>
                                <p class="mt-1 text-sm font-semibold text-[#0f6b6e]">
                                    @if ($package->price_per_person)
                                        Rp {{ number_format($package->price_per_person, 0, ',', '.') }}
                                    @else
                                        —
                                    @endif
                                </p>
                            </div>
                            @if ($package->is_active)
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-secondary">Nonaktif</span>
                            @endif
                        </div>
                        <div class="mt-4 flex flex-wrap items-center gap-2">
                            <a href="{{ route('admin.packages.edit', $package) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                            <form method="POST" action="{{ route('admin.packages.toggle', $package) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $package->is_active ? 'btn-secondary' : 'btn-primary' }}">{{ $package->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.packages.destroy', $package) }}" class="d-inline" data-confirm="Hapus paket {{ $package->name }}?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
