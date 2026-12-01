@extends('layouts.admin')

@section('title', 'Dashboard Ringkasan')
@section('subtitle', 'Pantau paket dan inquiry ValteraTravel hari ini secara real-time.')

@section('content')
<div class="row">
    <div class="col-md-6 col-lg-3">
        <div class="card vt-stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="vt-stat-icon vt-stat-icon-mint"><i class="fas fa-envelope"></i></span>
                    <span class="vt-stat-badge">{{ $todayInquiryCount }} Hari Ini</span>
                </div>
                <p class="vt-stat-value">{{ $inquiryCount }}</p>
                <p class="vt-stat-label mb-0">Inquiry Masuk</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card vt-stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="vt-stat-icon vt-stat-icon-slate"><i class="fas fa-inbox"></i></span>
                    <span class="vt-stat-badge">{{ $newInquiryCount }} Baru</span>
                </div>
                <p class="vt-stat-value">{{ $newInquiryCount }}</p>
                <p class="vt-stat-label mb-0">Inquiry Baru</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card vt-stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="vt-stat-icon vt-stat-icon-lavender"><i class="fas fa-suitcase-rolling"></i></span>
                    <span class="vt-stat-badge">{{ $activePackageCount }} Paket</span>
                </div>
                <p class="vt-stat-value">{{ $activePackageCount }}</p>
                <p class="vt-stat-label mb-0">Paket Aktif</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card vt-stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="vt-stat-icon vt-stat-icon-amber"><i class="fas fa-map-marked-alt"></i></span>
                </div>
                <p class="vt-stat-value">{{ $packageCount }}</p>
                <p class="vt-stat-label mb-0">Total Paket</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="card-title mb-0">Inquiry Terbaru</h3>
                    <p class="admin-card-subtitle mb-0">Permintaan masuk terakhir</p>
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
    <div class="col-lg-4">
        @php
            $activePct = $packageCount ? (int) round($activePackageCount / $packageCount * 100) : 0;
            $inactivePct = $packageCount ? 100 - $activePct : 0;
        @endphp
        <div class="card">
            <div class="card-header">
                <h3 class="card-title mb-0">Status Paket</h3>
                <p class="admin-card-subtitle mb-0">Distribusi ketersediaan paket saat ini</p>
            </div>
            <div class="card-body">
                <div class="vt-status-row">
                    <span class="vt-status-dot vt-status-dot-green"></span>
                    <span class="vt-status-label">AKTIF</span>
                    <span class="vt-status-count ml-auto">{{ $activePackageCount }} Paket</span>
                </div>
                <div class="progress vt-status-bar">
                    <div class="progress-bar vt-status-bar-green" role="progressbar" style="width: {{ $activePct }}%" aria-valuenow="{{ $activePct }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="vt-status-row">
                    <span class="vt-status-dot vt-status-dot-grey"></span>
                    <span class="vt-status-label">NONAKTIF</span>
                    <span class="vt-status-count ml-auto">{{ $inactivePackageCount }} Paket</span>
                </div>
                <div class="progress vt-status-bar">
                    <div class="progress-bar vt-status-bar-grey" role="progressbar" style="width: {{ $inactivePct }}%" aria-valuenow="{{ $inactivePct }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="vt-status-summary">
                    <div class="vt-status-summary-item">
                        <span class="vt-status-summary-label">Total paket</span>
                        <span class="vt-status-summary-value">{{ $packageCount }}</span>
                    </div>
                    <div class="vt-status-summary-item">
                        <span class="vt-status-summary-label">Aktif</span>
                        <span class="vt-status-summary-value vt-status-summary-green">{{ $activePackageCount }}</span>
                    </div>
                    <div class="vt-status-summary-item">
                        <span class="vt-status-summary-label">Nonaktif</span>
                        <span class="vt-status-summary-value">{{ $inactivePackageCount }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
