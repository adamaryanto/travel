@extends('layouts.admin')

@section('title', 'Edit Profil')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit profil admin</h3>
    </div>
    <form method="POST" action="{{ route('admin.settings.update') }}">
        <div class="card-body">
            @csrf
            @method('PUT')
            <p class="text-muted">Perbarui identitas dan kata sandi akun yang digunakan untuk masuk ke panel admin.</p>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="name">Nama lengkap</label>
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
                        <input type="password" id="password" name="password" autocomplete="new-password" class="form-control">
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
