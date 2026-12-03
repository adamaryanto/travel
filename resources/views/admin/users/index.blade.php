@extends('layouts.admin')

@section('title', 'User')
@section('subtitle', 'Daftar akun pengguna yang terdaftar, baik manual maupun melalui Google.')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title mb-0">Daftar user</h3>
    </div>
    <div class="card-body p-0">
        @if ($users->isEmpty())
            <div class="admin-empty">Belum ada user terdaftar.</div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Sumber</th>
                            <th>Inquiry</th>
                            <th>Terdaftar</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>
                                    <div class="admin-name">{{ $user->name }}</div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if ($user->provider === 'google')
                                        <span class="badge badge-info">Google</span>
                                    @else
                                        <span class="badge badge-secondary">Manual</span>
                                    @endif
                                </td>
                                <td>{{ $inquiryCounts[$user->email] ?? 0 }}</td>
                                <td>{{ $user->created_at->format('d M Y') }}</td>
                                <td class="text-right">
                                    <a href="{{ route('admin.inquiries.index', ['q' => $user->email]) }}" class="btn btn-sm btn-outline-secondary">Lihat inquiry</a>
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
