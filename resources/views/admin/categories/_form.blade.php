<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="name">Nama kategori</label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name ?? '') }}" required maxlength="100" class="form-control" placeholder="Misal: Family Trip">
        </div>
    </div>
    <div class="col-12">
        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="3" maxlength="300" class="form-control">{{ old('description', $category->description ?? '') }}</textarea>
        </div>
    </div>
    <div class="col-12">
        <div class="form-group">
            <input type="hidden" name="is_active" value="0">
            <div class="form-check">
                <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true)) class="form-check-input">
                <label for="is_active" class="form-check-label">Aktif (tampil di landing page)</label>
            </div>
        </div>
    </div>
</div>
