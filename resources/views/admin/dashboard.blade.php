@extends('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Pantau paket dan inquiry ValteraTravel hari ini.')

@section('content')
<div class="row">
    <div class="col-lg-6 col-12">
        <div class="card admin-stat-card">
            <div class="card-body d-flex justify-content-between align-items-start">
                <div>
                    <p class="admin-stat-label">Paket wisata</p>
                    <p class="admin-stat-value mb-0">{{ $packageCount }}</p>
                    <p class="admin-stat-meta mb-0">{{ $activePackageCount }} aktif</p>
                </div>
                <span class="admin-stat-icon"><i class="fas fa-suitcase-rolling"></i></span>
            </div>
            <a href="{{ route('admin.packages.index') }}" class="admin-stat-footer">
                <span>Kelola paket</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-6 col-12">
        <div class="card admin-stat-card">
            <div class="card-body d-flex justify-content-between align-items-start">
                <div>
                    <p class="admin-stat-label">Inquiry masuk</p>
                    <p class="admin-stat-value mb-0">{{ $inquiryCount }}</p>
                    <p class="admin-stat-meta mb-0">{{ $newInquiryCount }} belum diproses</p>
                </div>
                <span class="admin-stat-icon"><i class="fas fa-envelope"></i></span>
            </div>
            <a href="{{ route('admin.inquiries.index') }}" class="admin-stat-footer">
                <span>Lihat inquiry</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="card-title mb-0">Inquiry terbaru</h3>
                    <p class="admin-card-subtitle mb-0">3 permintaan masuk terakhir</p>
                </div>
                <a href="{{ route('admin.inquiries.index') }}" class="btn btn-tool">Lihat semua <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
            <div class="card-body p-0">
                @if ($latestInquiries->isEmpty())
                    <div class="admin-empty">Belum ada inquiry masuk.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-valign-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Paket</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($latestInquiries as $inquiry)
                                    <tr>
                                        <td>
                                            <div class="admin-name">{{ $inquiry->name }}</div>
                                            <div class="admin-sub">{{ $inquiry->email }}</div>
                                        </td>
                                        <td>{{ $inquiry->package?->name ?? '—' }}</td>
                                        <td>
                                            @if ($inquiry->status === 'baru')
                                                <span class="badge badge-warning">{{ $inquiry->status }}</span>
                                            @elseif ($inquiry->status === 'dihubungi')
                                                <span class="badge badge-info">{{ $inquiry->status }}</span>
                                            @else
                                                <span class="badge badge-success">{{ $inquiry->status }}</span>
                                            @endif
                                        </td>
                                        <td class="admin-sub">{{ $inquiry->created_at->format('d M Y H:i') }}</td>
                                        <td class="text-right">
                                            <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
