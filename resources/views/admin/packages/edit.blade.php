@extends('layouts.admin')

@section('title', 'Ubah Paket')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Ubah paket: {{ $package->name }}</h3>
        <div class="card-tools">
            <a href="{{ route('admin.packages.index') }}" class="btn btn-tool"><i data-lucide="arrow-left" size="16" class="mr-1"></i> Kembali</a>
        </div>
    </div>
    <form method="POST" action="{{ route('admin.packages.update', $package) }}" enctype="multipart/form-data">
        <div class="card-body">
            @csrf
            @method('PUT')
            @include('admin.packages._form', ['package' => $package])
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary"><i data-lucide="save" size="16" class="mr-1"></i> Simpan perubahan</button>
            <a href="{{ route('admin.packages.index') }}" class="btn btn-default ml-2">Batal</a>
        </div>
    </form>
</div>
@endsection
