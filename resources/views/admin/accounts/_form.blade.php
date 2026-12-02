<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method === 'PUT')
        @method('PUT')
    @endif

    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h4 class="vt-section-title">Informasi Akun</h4>

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user?->name) }}" required maxlength="255" class="form-control" placeholder="Masukkan nama lengkap">
                    @error('name') <p class="vt-field-error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user?->email) }}" required maxlength="255" class="form-control" placeholder="email@example.com">
                    @error('email') <p class="vt-field-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="col-md-6">
                <h4 class="vt-section-title">Keamanan</h4>

                <div class="form-group">
                    <label for="password">{{ $user ? 'Password baru (opsional)' : 'Password' }}</label>
                    <input type="password" id="password" name="password" @required(! $user) minlength="8" autocomplete="new-password" class="form-control" placeholder="Minimal 8 karakter">
                    @error('password') <p class="vt-field-error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" @required(! $user) autocomplete="new-password" class="form-control" placeholder="Ulangi password">
                </div>
            </div>
        </div>
    </div>

    <div class="card-footer d-flex justify-content-between align-items-center" style="gap: 12px;">
        <span class="text-muted"><small>Kosongkan password jika tidak ingin mengubahnya.</small></span>
        <button type="submit" class="btn btn-primary"><i data-lucide="save" size="16" class="mr-1"></i> {{ $submitLabel }}</button>
    </div>
</form>
