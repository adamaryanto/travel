@extends('layouts.admin')

@section('title', 'Akun Admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ $editing ? 'Ubah akun' : 'Tambah akun admin' }}</h3>
        @if ($editing)
            <div class="card-tools"><a href="{{ route('admin.accounts.index') }}" class="btn btn-tool">Batal</a></div>
        @endif
    </div>
    <form method="POST" action="{{ $editing ? route('admin.accounts.update', $editing) : route('admin.accounts.store') }}">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="name">Nama lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $editing?->name) }}" required maxlength="255" class="form-control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $editing?->email) }}" required maxlength="255" class="form-control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="password">{{ $editing ? 'Password baru (opsional)' : 'Password' }}</label>
                        <input type="password" id="password" name="password" @required(! $editing) minlength="8" autocomplete="new-password" class="form-control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" @required(! $editing) autocomplete="new-password" class="form-control">
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> {{ $editing ? 'Simpan perubahan' : 'Tambah akun' }}</button>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">Daftar akun admin</h3></div>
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
                            <td class="text-nowrap">
                                <a href="{{ route('admin.accounts.edit', $user) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                                @if ($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.accounts.destroy', $user) }}" class="d-inline" onsubmit="return confirm('Hapus akun {{ $user->email }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
