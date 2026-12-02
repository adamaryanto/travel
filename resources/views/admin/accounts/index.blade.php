@extends('layouts.admin')

@section('title', 'Akun Admin')
@section('subtitle', 'Daftar akun yang bisa login ke admin ValteraTravel.')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar akun admin</h3>
        <div class="card-tools ml-auto">
            <a href="{{ route('admin.accounts.create') }}" class="btn btn-primary"><i data-lucide="plus" size="16" class="mr-1"></i> Tambah akun</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Dibuat</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>
                                <div class="admin-name">
                                    {{ $user->name }}
                                    @if ($user->id === auth()->id())
                                        <span class="badge badge-info ml-1">Anda</span>
                                    @endif
                                </div>
                                <div class="admin-sub">{{ $user->email }}</div>
                            </td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                            <td class="text-nowrap text-right">
                                <a href="{{ route('admin.accounts.edit', $user) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                                <form method="POST" action="{{ route('admin.accounts.destroy', $user) }}" class="d-inline ml-1" data-confirm="Hapus akun {{ $user->email }}?">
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
    </div>
</div>
@endsection
