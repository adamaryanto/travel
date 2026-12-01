@extends('layouts.admin')

@section('title', 'Inquiry Masuk')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Inquiry masuk</h3>
    </div>
    <div class="card-body p-0">
        @if ($inquiries->isEmpty())
            <div class="p-4 text-muted">Belum ada inquiry masuk.</div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama</th>
                            <th>Paket</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($inquiries as $inquiry)
                            <tr>
                                <td class="text-nowrap">{{ $inquiry->created_at->format('d M Y H:i') }}</td>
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
                                <td class="text-right"><a href="{{ route('admin.inquiries.show', $inquiry) }}" class="btn btn-sm btn-outline-secondary">Lihat</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer clearfix">{{ $inquiries->links('pagination::bootstrap-4') }}</div>
        @endif
    </div>
</div>
@endsection
