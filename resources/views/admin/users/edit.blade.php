@extends('layouts.admin')

@section('title', 'Ubah User')
@section('subtitle', 'Perbarui identitas atau kata sandi akun pengguna.')

@section('content')
<a href="{{ route('admin.users.index') }}" class="vt-back-link"><i data-lucide="arrow-left" size="16"></i> Kembali ke Daftar</a>

<div class="card">
    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="255" class="form-control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255" class="form-control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="password">Password baru (opsional)</label>
                        <input type="password" id="password" name="password" minlength="8" autocomplete="new-password" class="form-control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" class="form-control">
                    </div>
                </div>
            </div>
            <p class="text-muted"><small>Kosongkan password jika tidak ingin mengubahnya.</small></p>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary"><i data-lucide="save" size="16" class="mr-1"></i> Simpan perubahan</button>
        </div>
    </form>
</div>
@endsection
