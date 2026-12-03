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
                            <th>Inquiry</th>
                            <th>Terdaftar</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>
                                    <div class="admin-name">
                                        {{ $user->name }}
                                        @unless ($user->is_active)
                                            <span class="badge badge-secondary ml-1">Blokir</span>
                                        @endunless
                                    </div>
                                    @if ($user->block_reason)
                                        <div class="admin-sub">Alasan: {{ $user->block_reason }}</div>
                                    @endif
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $inquiryCounts[$user->email] ?? 0 }}</td>
                                <td>{{ $user->created_at->format('d M Y') }}</td>
                                <td class="text-nowrap text-right">
                                    <div class="d-flex align-items-center" style="gap: 6px;">
                                        <a href="{{ route('admin.inquiries.index', ['q' => $user->email]) }}" class="btn btn-sm btn-outline-secondary" title="Lihat inquiry" aria-label="Lihat inquiry"><i data-lucide="mail" size="13"></i></a>
                                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-secondary" title="Ubah" aria-label="Ubah"><i data-lucide="pencil" size="13"></i></a>
                                        <form method="POST" action="{{ route('admin.users.toggle-block', $user) }}" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="block_reason" class="vt-block-reason">
                                            <button type="button" data-block-trigger data-name="{{ $user->name }}" data-active="{{ $user->is_active ? '1' : '0' }}" class="btn btn-sm {{ $user->is_active ? 'btn-outline-danger' : 'btn-primary' }}" title="{{ $user->is_active ? 'Blokir' : 'Buka blokir' }}" aria-label="{{ $user->is_active ? 'Blokir' : 'Buka blokir' }}"><i data-lucide="{{ $user->is_active ? 'ban' : 'circle-check' }}" size="13"></i></button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline" data-confirm="Hapus user {{ $user->email }}?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus" aria-label="Hapus"><i data-lucide="trash-2" size="13"></i></button>
                                        </form>
                                    </div>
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
