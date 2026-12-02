@extends('layouts.admin')

@section('title', 'Konten Landing')

@section('content')
@php
    $logoSrc = null;
    if (! empty($landing['logo'])) {
        $logoSrc = str_starts_with($landing['logo'], 'http://') || str_starts_with($landing['logo'], 'https://') || str_starts_with($landing['logo'], '/')
            ? $landing['logo']
            : asset('storage/'.$landing['logo']);
    }

    $heroSrc = \App\Models\SiteSetting::imageUrl($landing['hero_image'] ?? null);
@endphp

<form method="POST" action="{{ route('admin.landing-content.update') }}" enctype="multipart/form-data" id="landing-form">
    @csrf
    @method('PUT')

    <div class="card">
        <div class="card-header"><h3 class="card-title">Brand &amp; Logo</h3></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="brand">Nama brand</label>
                        <input type="text" id="brand" name="brand" value="{{ old('brand', $landing['brand']) }}" required maxlength="100" class="form-control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="logo">Logo (opsional)</label>
                        <input type="file" id="logo" name="logo" accept="image/jpeg,image/png,image/webp" class="form-control-file">
                        <small class="form-text text-muted">Gambar PNG transparan disarankan, maksimal 2 MB.</small>
                        <img id="logo-preview" src="{{ $logoSrc }}" alt="Pratinjau logo" class="img-thumbnail mt-2" style="max-height: 80px; {{ $logoSrc ? '' : 'display: none;' }}">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title">Background hero</h3></div>
        <div class="card-body">
            <div class="form-group">
                <label for="hero_image">Gambar background</label>
                <input type="file" id="hero_image" name="hero_image" accept="image/jpeg,image/png,image/webp" class="form-control-file">
                <small class="form-text text-muted">Ukuran disarankan 1920 × 1080 px (rasio 16:9), maksimal 2 MB.</small>
                <img id="hero-preview" src="{{ $heroSrc }}" alt="Pratinjau background hero" class="img-thumbnail mt-2" style="max-height: 160px;">
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title">Rentang budget pencarian</h3></div>
        <div class="card-body">
            <p class="text-muted mb-4">Atur batas minimal, maksimal, dan langkah slider budget di halaman utama.</p>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="budget_min">Budget minimal (Rp)</label>
                        <input type="text" inputmode="numeric" id="budget_min" name="budget[min]" value="{{ number_format((int) (old('budget.min') ?? $landing['budget']['min']), 0, '.', ',') }}" required class="form-control vt-budget-input">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="budget_max">Budget maksimal (Rp)</label>
                        <input type="text" inputmode="numeric" id="budget_max" name="budget[max]" value="{{ number_format((int) (old('budget.max') ?? $landing['budget']['max']), 0, '.', ',') }}" required class="form-control vt-budget-input">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="budget_step">Langkah (Rp)</label>
                        <input type="text" inputmode="numeric" id="budget_step" name="budget[step]" value="{{ number_format((int) (old('budget.step') ?? $landing['budget']['step']), 0, '.', ',') }}" required class="form-control vt-budget-input">
                    </div>
                </div>
            </div>
            <small class="form-text text-muted">Angka ditampilkan dengan koma sebagai pemisah ribuan.</small>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title">Destinasi</h3></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Keterangan atas</label>
                        <input type="text" name="destinations[kicker]" value="{{ old('destinations.kicker', $landing['destinations']['kicker']) }}" required maxlength="100" class="form-control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Judul section</label>
                        <input type="text" name="destinations[title]" value="{{ old('destinations.title', $landing['destinations']['title']) }}" required maxlength="150" class="form-control">
                    </div>
                </div>
            </div>
            @foreach ($landing['destinations']['items'] as $i => $item)
                <div class="landing-group">
                    <h5 class="mb-3">Destinasi {{ $loop->iteration }}</h5>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Nama</label>
                                <input type="text" name="destinations[items][{{ $i }}][name]" value="{{ old('destinations.items.'.$i.'.name', $item['name']) }}" required maxlength="100" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Wilayah</label>
                                <input type="text" name="destinations[items][{{ $i }}][region]" value="{{ old('destinations.items.'.$i.'.region', $item['region']) }}" required maxlength="100" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            @php($destSrc = \App\Models\SiteSetting::imageUrl($item['image']))
                            <div class="form-group">
                                <label>Gambar</label>
                                <input type="file" name="destinations[items][{{ $i }}][image]" accept="image/jpeg,image/png,image/webp" class="form-control-file">
                                <small class="form-text text-muted">Ukuran disarankan 900 × 1200 px (rasio 3:4), maksimal 2 MB.</small>
                                @if ($destSrc)
                                    <img src="{{ $destSrc }}" alt="Gambar destinasi" class="img-thumbnail mt-2" style="max-height: 100px;">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title">Kenapa ValteraTravel</h3></div>
        <div class="card-body">
            <div class="form-group">
                <label>Judul section</label>
                <input type="text" name="why[title]" value="{{ old('why.title', $landing['why']['title']) }}" required maxlength="150" class="form-control">
            </div>
            @foreach ($landing['why']['items'] as $i => $item)
                <div class="landing-group">
                    <h5 class="mb-3">Poin {{ $loop->iteration }}</h5>
                    <div class="form-group">
                        <label>Judul</label>
                        <input type="text" name="why[items][{{ $i }}][title]" value="{{ old('why.items.'.$i.'.title', $item['title']) }}" required maxlength="150" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="why[items][{{ $i }}][description]" rows="2" required maxlength="300" class="form-control">{{ old('why.items.'.$i.'.description', $item['description']) }}</textarea>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title">Dari memilih paket sampai berangkat</h3></div>
        <div class="card-body">
            <div class="form-group">
                <label>Judul section</label>
                <input type="text" name="steps[title]" value="{{ old('steps.title', $landing['steps']['title']) }}" required maxlength="150" class="form-control">
            </div>
            @foreach ($landing['steps']['items'] as $i => $item)
                <div class="landing-group">
                    <h5 class="mb-3">Langkah {{ $loop->iteration }}</h5>
                    <div class="form-group">
                        <label>Judul</label>
                        <input type="text" name="steps[items][{{ $i }}][title]" value="{{ old('steps.items.'.$i.'.title', $item['title']) }}" required maxlength="150" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="steps[items][{{ $i }}][description]" rows="2" required maxlength="300" class="form-control">{{ old('steps.items.'.$i.'.description', $item['description']) }}</textarea>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title">Pertanyaan umum</h3></div>
        <div class="card-body">
            <div class="form-group">
                <label>Judul section</label>
                <input type="text" name="faq[title]" value="{{ old('faq.title', $landing['faq']['title']) }}" required maxlength="150" class="form-control">
            </div>
            @foreach ($landing['faq']['items'] as $i => $item)
                <div class="landing-group">
                    <h5 class="mb-3">Pertanyaan {{ $loop->iteration }}</h5>
                    <div class="form-group">
                        <label>Pertanyaan</label>
                        <input type="text" name="faq[items][{{ $i }}][question]" value="{{ old('faq.items.'.$i.'.question', $item['question']) }}" required maxlength="300" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Jawaban</label>
                        <textarea name="faq[items][{{ $i }}][answer]" rows="3" required maxlength="1000" class="form-control">{{ old('faq.items.'.$i.'.answer', $item['answer']) }}</textarea>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title">Footer</h3></div>
        <div class="card-body">
            <div class="form-group">
                <label>Tagline</label>
                <input type="text" name="footer[tagline]" value="{{ old('footer.tagline', $landing['footer']['tagline']) }}" required maxlength="300" class="form-control">
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Judul kontak</label>
                        <input type="text" name="footer[contact_title]" value="{{ old('footer.contact_title', $landing['footer']['contact_title']) }}" required maxlength="100" class="form-control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Detail kontak</label>
                        <input type="text" name="footer[contact_detail]" value="{{ old('footer.contact_detail', $landing['footer']['contact_detail']) }}" required maxlength="300" class="form-control">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Hak cipta</label>
                <input type="text" name="footer[copyright]" value="{{ old('footer.copyright', $landing['footer']['copyright']) }}" required maxlength="300" class="form-control">
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary"><i data-lucide="save" size="16" class="mr-1"></i> Simpan perubahan</button>
</form>

<script>
    var heroInput = document.getElementById('hero_image');
    heroInput.addEventListener('change', function (event) {
        var file = event.target.files[0];
        if (! file) return;
        var preview = document.getElementById('hero-preview');
        if (preview.dataset.objectUrl) URL.revokeObjectURL(preview.dataset.objectUrl);
        var url = URL.createObjectURL(file);
        preview.dataset.objectUrl = url;
        preview.src = url;
    });

    var logoInput = document.getElementById('logo');
    logoInput.addEventListener('change', function (event) {
        var file = event.target.files[0];
        if (! file) return;
        var preview = document.getElementById('logo-preview');
        if (preview.dataset.objectUrl) URL.revokeObjectURL(preview.dataset.objectUrl);
        var url = URL.createObjectURL(file);
        preview.dataset.objectUrl = url;
        preview.src = url;
        preview.style.display = 'block';
    });

    document.querySelectorAll('input[type="file"][name^="destinations[items]"]').forEach(function (input) {
        input.addEventListener('change', function (event) {
            var file = event.target.files[0];
            if (! file) return;
            var group = event.target.closest('.form-group');
            var image = group.querySelector('img');
            if (! image) {
                image = document.createElement('img');
                image.className = 'img-thumbnail mt-2';
                image.style.maxHeight = '100px';
                group.appendChild(image);
            }
            if (image.dataset.objectUrl) URL.revokeObjectURL(image.dataset.objectUrl);
            var url = URL.createObjectURL(file);
            image.dataset.objectUrl = url;
            image.src = url;
        });
    });

    var budgetInputs = document.querySelectorAll('.vt-budget-input');
    budgetInputs.forEach(function (input) {
        input.addEventListener('blur', function () {
            var digits = input.value.replace(/[^0-9]/g, '');
            if (digits !== '') {
                input.value = Number(digits).toLocaleString('en-US');
            }
        });
    });

    document.getElementById('landing-form').addEventListener('submit', function () {
        budgetInputs.forEach(function (input) {
            input.value = input.value.replace(/,/g, '');
        });
    });
</script>
@endsection
