<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="name">Nama paket</label>
            <input type="text" id="name" name="name" value="{{ old('name', $package->name) }}" required maxlength="150" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="location">Lokasi</label>
            <input type="text" id="location" name="location" value="{{ old('location', $package->location) }}" required maxlength="100" placeholder="Bali" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="country">Negara</label>
            <input type="text" id="country" name="country" value="{{ old('country', $package->country) }}" required maxlength="100" placeholder="Indonesia" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="category">Kategori</label>
            <select id="category" name="category" required class="form-control">
                @foreach (App\Models\PackageCategory::where('is_active', true)->orderBy('id')->pluck('name', 'slug') as $value => $label)
                    <option value="{{ $value }}" @selected(old('category', $package->category ?? 'inbound') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="duration_days">Durasi (hari)</label>
            <input type="number" id="duration_days" name="duration_days" value="{{ old('duration_days', $package->duration_days) }}" required min="1" max="365" class="form-control">
        </div>
    </div>
    <div class="col-12">
        <div class="form-group">
            <label for="highlights">Highlight (dipisah koma)</label>
            <input type="text" id="highlights" name="highlights" value="{{ old('highlights', $package->highlights) }}" required maxlength="500" placeholder="Sunrise Tegalalang, kelas memasak, Uluwatu" class="form-control">
        </div>
    </div>
    <div class="col-12">
        <div class="form-group">
            <label for="image">Gambar paket</label>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="form-control-file">
            <small class="form-text text-muted">Ukuran disarankan 1200 × 900 px (rasio 4:3), maksimal 2 MB. Format: JPG, PNG, atau WebP.</small>
            @if ($package->image_url)
                <img id="image-preview" src="{{ $package->image_url }}" alt="Pratinjau gambar paket" class="img-thumbnail mt-2" style="max-height: 160px;">
            @endif
        </div>
    </div>
    <script>
        document.getElementById('image').addEventListener('change', function (event) {
            var file = event.target.files[0];
            if (! file) return;
            var preview = document.getElementById('image-preview');
            if (! preview) {
                preview = document.createElement('img');
                preview.id = 'image-preview';
                preview.alt = 'Pratinjau gambar paket';
                preview.className = 'img-thumbnail mt-2';
                preview.style.maxHeight = '160px';
                event.target.closest('.form-group').appendChild(preview);
            }
            if (preview.dataset.objectUrl) URL.revokeObjectURL(preview.dataset.objectUrl);
            var url = URL.createObjectURL(file);
            preview.dataset.objectUrl = url;
            preview.src = url;
        });
    </script>
    <div class="col-md-6">
        <div class="form-group">
            <label for="price_per_person">Harga per orang (Rp, boleh kosong)</label>
            <input type="number" id="price_per_person" name="price_per_person" value="{{ old('price_per_person', $package->price_per_person) }}" min="0" step="0.01" class="form-control">
        </div>
    </div>
    <div class="col-12">
        <div class="form-group">
            <label for="departure_dates">Tanggal keberangkatan (boleh kosong, satu tanggal per baris, format YYYY-MM-DD)</label>
            <textarea id="departure_dates" name="departure_dates" rows="4" class="form-control">{{ old('departure_dates', $package->departure_dates ? implode("\n", $package->departure_dates) : '') }}</textarea>
        </div>
    </div>
    <div class="col-12">
        <div class="form-group">
            <input type="hidden" name="is_active" value="0">
            <div class="form-check">
                <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $package->is_active ?? true)) class="form-check-input">
                <label for="is_active" class="form-check-label">Aktif (tampil di landing page)</label>
            </div>
        </div>
    </div>
</div>
