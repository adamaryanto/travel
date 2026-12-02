<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method === 'PUT')
        @method('PUT')
    @endif
    <div class="card-body vt-form-body">
        <div class="row">
            <div class="col-md-6">
                <div class="vt-form-section-head">
                    <span class="vt-form-section-icon vt-form-section-icon-blue"><i data-lucide="user" size="18"></i></span>
                    <h4>Informasi Akun</h4>
                </div>

                <div class="vt-field">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user?->name) }}" required maxlength="255" class="form-control vt-input" placeholder="Masukkan nama lengkap">
                    @error('name') <p class="vt-field-error">{{ $message }}</p> @enderror
                </div>

                <div class="vt-field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user?->email) }}" required maxlength="255" class="form-control vt-input" placeholder="email@example.com">
                    @error('email') <p class="vt-field-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="vt-form-section-head">
                    <span class="vt-form-section-icon vt-form-section-icon-amber"><i data-lucide="key-round" size="18"></i></span>
                    <h4>Keamanan</h4>
                </div>

                <div class="vt-field">
                    <label for="password">{{ $user ? 'Password baru (opsional)' : 'Password' }}</label>
                    <input type="password" id="password" name="password" @required(! $user) minlength="8" autocomplete="new-password" class="form-control vt-input" placeholder="••••••••">
                    @error('password') <p class="vt-field-error">{{ $message }}</p> @enderror
                </div>

                <div class="vt-field">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" @required(! $user) autocomplete="new-password" class="form-control vt-input" placeholder="••••••••">
                </div>
            </div>
        </div>

        <div class="vt-form-submit">
            <button type="submit" class="btn btn-primary vt-submit-btn"><i data-lucide="user-plus" size="16" class="mr-2"></i> {{ $submitLabel }}</button>
        </div>
    </div>
</form>
