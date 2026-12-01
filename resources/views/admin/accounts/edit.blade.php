@extends('layouts.admin')

@section('title', 'Ubah Akun Admin')
@section('subtitle', 'Ubah nama, email, atau password akun ini.')

@section('content')
<a href="{{ route('admin.accounts.index') }}" class="vt-back-link"><i class="fas fa-arrow-left"></i> Kembali ke Daftar</a>

<div class="card vt-form-card">
    @include('admin.accounts._form', [
        'action' => route('admin.accounts.update', $user),
        'method' => 'PUT',
        'user' => $user,
        'submitLabel' => 'Simpan perubahan',
    ])
</div>

@if ($user->id !== auth()->id())
<div class="card">
    <div class="card-header">
        <h3 class="card-title mb-0">Hapus akun</h3>
    </div>
    <div class="card-body d-flex justify-content-between align-items-center">
        <p class="mb-0">Akun <strong>{{ $user->email }}</strong> tidak akan bisa login lagi setelah dihapus.</p>
        <form method="POST" action="{{ route('admin.accounts.destroy', $user) }}" onsubmit="return confirm('Hapus akun {{ $user->email }}?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">Hapus akun</button>
        </form>
    </div>
</div>
@endif
@endsection
