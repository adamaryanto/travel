@extends('layouts.admin')

@section('title', 'Tambah Paket')

@section('content')
@php($package = new \App\Models\Package)

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Tambah paket</h3>
    </div>
    <form method="POST" action="{{ route('admin.packages.store') }}" enctype="multipart/form-data">
        <div class="card-body">
            @csrf
            @include('admin.packages._form', ['package' => $package])
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary"><i data-lucide="save" size="16" class="mr-1"></i> Simpan paket</button>
            <a href="{{ route('admin.packages.index') }}" class="btn btn-default ml-2">Batal</a>
        </div>
    </form>
</div>
@endsection
