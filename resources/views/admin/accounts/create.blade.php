@extends('layouts.admin')

@section('title', 'Tambah Akun Admin')
@section('subtitle', 'Buat akun baru yang bisa login ke admin ValteraTravel.')

@section('content')
<a href="{{ route('admin.accounts.index') }}" class="vt-back-link"><i data-lucide="arrow-left" size="16"></i> Kembali ke Daftar</a>

<div class="card vt-form-card">
    @include('admin.accounts._form', [
        'action' => route('admin.accounts.store'),
        'method' => 'POST',
        'user' => null,
        'submitLabel' => 'Tambah akun',
    ])
</div>
@endsection
