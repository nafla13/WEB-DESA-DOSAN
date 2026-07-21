@extends('layouts.app')
@section('title', 'Edit User — ' . $user->name)
@section('page-title', 'Edit User')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">

        <div class="mb-3">
            <a href="{{ route('admin.users.index') }}" class="text-muted text-decoration-none" style="font-size:.875rem;">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar User
            </a>
        </div>

        <div class="form-card">
            <div class="d-flex align-items-center gap-3 mb-4 pb-3" style="border-bottom:2px solid #eff6ff;">
                @php
                    $c = ['#0b192c','#1e3a8a','#0d9488','#7c3aed','#c2410c'];
                    $col = $c[crc32($user->name) % count($c)];
                @endphp
                <div style="width:44px;height:44px;border-radius:12px;background:{{ $col }};
                            display:flex;align-items:center;justify-content:center;
                            font-size:1.2rem;font-weight:700;color:#fff;flex-shrink:0;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h5 class="mb-0 fw-700">{{ $user->name }}</h5>
                    <small class="text-muted">{{ $user->email }}</small>
                </div>
            </div>

            @if($errors->any())
                <div class="alert alert-danger d-flex align-items-start gap-2 mb-4">
                    <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                    <ul class="mb-0 ps-2" style="font-size:.875rem;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf @method('PUT')

                {{-- Role Selector --}}
                <div class="mb-4">
                    <label class="form-label">Role Akun <span class="text-danger">*</span></label>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="d-block">
                                <input type="radio" name="role" value="warga" class="d-none role-radio"
                                       {{ old('role', $user->role) === 'warga' ? 'checked' : '' }}>
                                <div class="role-card p-3 rounded-3 text-center"
                                     style="border:2px solid #e2e8f0;cursor:pointer;transition:all .2s;">
                                    <div style="font-size:1.8rem;margin-bottom:.4rem;">👤</div>
                                    <div class="fw-700" style="font-size:.9rem;color:#0d9488;">Warga</div>
                                    <div style="font-size:.72rem;color:#64748b;margin-top:.2rem;">Akun layanan warga</div>
                                </div>
                            </label>
                        </div>
                        <div class="col-6">
                            <label class="d-block">
                                <input type="radio" name="role" value="admin" class="d-none role-radio"
                                       {{ old('role', $user->role) === 'admin' ? 'checked' : '' }}>
                                <div class="role-card p-3 rounded-3 text-center"
                                     style="border:2px solid #e2e8f0;cursor:pointer;transition:all .2s;">
                                    <div style="font-size:1.8rem;margin-bottom:.4rem;">🛡️</div>
                                    <div class="fw-700" style="font-size:.9rem;color:#1e3a8a;">Admin</div>
                                    <div style="font-size:.72rem;color:#64748b;margin-top:.2rem;">Akses panel admin penuh</div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Opsional Reset Password --}}
                <div class="mb-4 p-3 rounded-3" style="background:#f8fafc;border:1px dashed #cbd5e1;">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="bi bi-key text-warning"></i>
                        <span class="fw-600" style="font-size:.875rem;">Reset Password (Opsional)</span>
                        <small class="text-muted ms-1">— Kosongkan jika tidak ingin mengubah</small>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label" style="font-size:.82rem;">Password Baru</label>
                            <div class="position-relative">
                                <input type="password" name="password" id="newPwd"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Min. 8 karakter">
                                <button type="button" class="btn btn-link position-absolute top-50 end-0 translate-middle-y pe-3 text-muted toggle-pwd"
                                        data-target="newPwd" style="font-size:.9rem;border:none;">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('password')<div class="text-danger mt-1" style="font-size:.8rem;">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-6">
                            <label class="form-label" style="font-size:.82rem;">Konfirmasi Password</label>
                            <div class="position-relative">
                                <input type="password" name="password_confirmation" id="confirmPwd"
                                       class="form-control" placeholder="Ulangi password baru">
                                <button type="button" class="btn btn-link position-absolute top-50 end-0 translate-middle-y pe-3 text-muted toggle-pwd"
                                        data-target="confirmPwd" style="font-size:.9rem;border:none;">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-3">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary flex-fill">Batal</a>
                    <button type="submit" class="btn btn-primary-custom flex-fill fw-600">
                        <i class="bi bi-floppy me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.role-radio').forEach(radio => {
    radio.addEventListener('change', updateRoleCards);
});
function updateRoleCards() {
    document.querySelectorAll('.role-radio').forEach(r => {
        const card = r.nextElementSibling;
        if (r.checked) {
            const color = r.value === 'admin' ? '#1e3a8a' : '#0d9488';
            card.style.border = `2px solid ${color}`;
            card.style.background = r.value === 'admin' ? '#eff6ff' : '#f0fdfa';
        } else {
            card.style.border = '2px solid #e2e8f0';
            card.style.background = '';
        }
    });
}
updateRoleCards();

document.querySelectorAll('.toggle-pwd').forEach(btn => {
    btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.target);
        const icon  = btn.querySelector('i');
        input.type  = input.type === 'password' ? 'text' : 'password';
        icon.className = input.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
    });
});
</script>
@endpush
