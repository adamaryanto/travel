@extends('layouts.admin')

@section('title', 'Detail Inquiry')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Inquiry dari {{ $inquiry->name }}</h3>
        <div class="card-tools">
            <a href="{{ route('admin.inquiries.index') }}" class="btn btn-tool"><i data-lucide="arrow-left" size="16" class="mr-1"></i> Kembali</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <dl class="row inquiry-meta">
                    <dt class="col-sm-4">Tanggal</dt>
                    <dd class="col-sm-8">{{ $inquiry->created_at->format('d M Y H:i') }}</dd>
                    <dt class="col-sm-4">Nama</dt>
                    <dd class="col-sm-8">{{ $inquiry->name }}</dd>
                    <dt class="col-sm-4">Email</dt>
                    <dd class="col-sm-8"><a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a></dd>
                    <dt class="col-sm-4">Telepon</dt>
                    <dd class="col-sm-8">{{ $inquiry->phone ?? '—' }}</dd>
                    <dt class="col-sm-4">Paket</dt>
                    <dd class="col-sm-8">{{ $inquiry->package?->name ?? 'Belum memilih paket tertentu' }}</dd>
                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8">
                        @if ($inquiry->status === 'baru')
                            <span class="badge badge-warning">{{ $inquiry->status }}</span>
                        @elseif ($inquiry->status === 'dihubungi')
                            <span class="badge badge-info">{{ $inquiry->status }}</span>
                        @else
                            <span class="badge badge-success">{{ $inquiry->status }}</span>
                        @endif
                    </dd>
                </dl>
            </div>
            <div class="col-md-6">
                <p class="mb-1 text-muted">Pesan</p>
                <p class="inquiry-message">{{ $inquiry->message }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Ubah status</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.inquiries.update', $inquiry) }}" class="form-inline">
            @csrf
            @method('PUT')
            <div class="form-group mr-3 mb-2">
                <label for="status" class="mr-2">Status inquiry</label>
                <select id="status" name="status" class="form-control">
                    @foreach (\App\Models\Inquiry::statuses() as $status)
                        <option value="{{ $status }}" @selected($inquiry->status === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary mb-2">Simpan status</button>
        </form>
    </div>
</div>

@if ($inquiry->reply_message)
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Balasan terkirim</h3>
    </div>
    <div class="card-body">
        <p class="mb-2 text-muted">
            Dikirim ke {{ $inquiry->email }}
            @if ($inquiry->replied_at)
                pada {{ $inquiry->replied_at->format('d M Y H:i') }} WIB
            @endif
        </p>
        <p class="inquiry-message" style="white-space: pre-line;">{{ $inquiry->reply_message }}</p>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ $inquiry->reply_message ? 'Kirim ulang balasan' : 'Balas inquiry' }}</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.inquiries.reply', $inquiry) }}">
            @csrf
            <div class="form-group">
                <label for="reply_message">Isi balasan</label>
                <textarea id="reply_message" name="reply_message" rows="5" maxlength="2000" required class="form-control" placeholder="Tulis balasan untuk {{ $inquiry->name }}...">{{ old('reply_message') }}</textarea>
                <small class="form-text text-muted">Balasan akan dikirim ke {{ $inquiry->email }} dari alamat email website.</small>
            </div>
            <button type="submit" class="btn btn-primary"><i data-lucide="send" size="16" class="mr-1"></i> Kirim balasan</button>
        </form>
    </div>
</div>
@endsection
