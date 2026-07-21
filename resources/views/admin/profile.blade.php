@extends('layouts.app')
@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('content')
<div class="row g-4">

    {{-- ── Kartu Data Diri ── --}}
    <div class="col-lg-6">
        <div class="form-card h-100">
            <div class="d-flex align-items-center gap-3 mb-4 pb-3" style="border-bottom:2px solid #eff6ff;">
                <div style="width:44px;height:44px;background:linear-gradient(135deg,#0b192c,#1e3a8a);
                            border-radius:12px;display:flex;align-items:center;justify-content:center;
                            font-size:1.3rem;color:#fff;flex-shrink:0;">
                    <i class="bi bi-person-circle"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-700">Data Diri</h5>
                    <small class="text-muted">Perbarui nama dan alamat email Anda</small>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success d-flex align-items-center gap-2 mb-3 alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any() && !$errors->has('current_password') && !$errors->has('password'))
                <div class="alert alert-danger d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <form action="{{ route('admin.profile.update') }}" method="POST">
                @csrf @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', auth()->user()->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', auth()->user()->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex align-items-center gap-3 p-3 mb-4 rounded-3"
                     style="background:#f8fafc;border:1px solid #e2e8f0;">
                    <div style="width:48px;height:48px;background:linear-gradient(135deg,#0b192c,#1e3a8a);
                                border-radius:12px;display:flex;align-items:center;justify-content:center;
                                font-size:1.1rem;color:#fff;font-weight:700;flex-shrink:0;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <div style="font-size:.85rem;font-weight:700;color:#0f172a;">{{ auth()->user()->name }}</div>
                        <div style="font-size:.75rem;color:#64748b;">{{ auth()->user()->email }}</div>
                        <span class="badge mt-1" style="background:{{ auth()->user()->isAdmin() ? '#1e3a8a' : '#0d9488' }};font-size:.7rem;">
                            {{ auth()->user()->isAdmin() ? 'Administrator' : 'Warga' }}
                        </span>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary-custom w-100">
                    <i class="bi bi-floppy me-1"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    {{-- ── Kartu Ganti Password ── --}}
    <div class="col-lg-6">
        <div class="form-card h-100">
            <div class="d-flex align-items-center gap-3 mb-4 pb-3" style="border-bottom:2px solid #eff6ff;">
                <div style="width:44px;height:44px;background:linear-gradient(135deg,#7c3aed,#4f46e5);
                            border-radius:12px;display:flex;align-items:center;justify-content:center;
                            font-size:1.3rem;color:#fff;flex-shrink:0;">
                    <i class="bi bi-shield-lock"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-700">Ganti Password</h5>
                    <small class="text-muted">Pastikan password baru minimal 8 karakter</small>
                </div>
            </div>

            @if(session('success_password'))
                <div class="alert alert-success d-flex align-items-center gap-2 mb-3 alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success_password') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->has('current_password') || $errors->has('password'))
                <div class="alert alert-danger d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>{{ $errors->first('current_password') ?: $errors->first('password') }}</div>
                </div>
            @endif

            <form action="{{ route('admin.profile.password') }}" method="POST">
                @csrf @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Password Saat Ini <span class="text-danger">*</span></label>
                    <div class="position-relative">
                        <input type="password" name="current_password" id="currentPwd"
                               class="form-control @error('current_password') is-invalid @enderror"
                               placeholder="••••••••" required>
                        <button type="button" class="btn btn-link position-absolute top-50 end-0 translate-middle-y pe-3 text-muted toggle-pwd"
                                data-target="currentPwd" style="font-size:.9rem;border:none;">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('current_password')
                        <div class="text-danger mt-1" style="font-size:.82rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Password Baru <span class="text-danger">*</span></label>
                    <div class="position-relative">
                        <input type="password" name="password" id="newPwd"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="••••••••" required minlength="8">
                        <button type="button" class="btn btn-link position-absolute top-50 end-0 translate-middle-y pe-3 text-muted toggle-pwd"
                                data-target="newPwd" style="font-size:.9rem;border:none;">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="text-danger mt-1" style="font-size:.82rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                    <div class="position-relative">
                        <input type="password" name="password_confirmation" id="confirmPwd"
                               class="form-control"
                               placeholder="••••••••" required minlength="8">
                        <button type="button" class="btn btn-link position-absolute top-50 end-0 translate-middle-y pe-3 text-muted toggle-pwd"
                                data-target="confirmPwd" style="font-size:.9rem;border:none;">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                {{-- Password Strength Indicator --}}
                <div class="mb-4">
                    <div class="d-flex gap-1 mb-1" id="strengthBars">
                        <div class="strength-bar" style="height:4px;flex:1;border-radius:2px;background:#e2e8f0;transition:background .3s;"></div>
                        <div class="strength-bar" style="height:4px;flex:1;border-radius:2px;background:#e2e8f0;transition:background .3s;"></div>
                        <div class="strength-bar" style="height:4px;flex:1;border-radius:2px;background:#e2e8f0;transition:background .3s;"></div>
                        <div class="strength-bar" style="height:4px;flex:1;border-radius:2px;background:#e2e8f0;transition:background .3s;"></div>
                    </div>
                    <small id="strengthLabel" class="text-muted"></small>
                </div>

                <button type="submit" class="btn w-100 fw-600"
                        style="background:linear-gradient(135deg,#7c3aed,#4f46e5);color:#fff;border:none;border-radius:8px;padding:.65rem;">
                    <i class="bi bi-lock me-1"></i> Perbarui Password
                </button>
            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
// Toggle password visibility
document.querySelectorAll('.toggle-pwd').forEach(btn => {
    btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.target);
        const icon  = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye';
        }
    });
});

// Password strength
document.getElementById('newPwd')?.addEventListener('input', function() {
    const val   = this.value;
    const bars  = document.querySelectorAll('.strength-bar');
    const label = document.getElementById('strengthLabel');
    let score = 0;
    if (val.length >= 8)             score++;
    if (/[A-Z]/.test(val))           score++;
    if (/[0-9]/.test(val))           score++;
    if (/[^A-Za-z0-9]/.test(val))    score++;

    const colors = ['#ef4444','#f59e0b','#3b82f6','#10b981'];
    const labels = ['Lemah','Cukup','Kuat','Sangat Kuat'];
    bars.forEach((bar, i) => {
        bar.style.background = i < score ? colors[score - 1] : '#e2e8f0';
    });
    label.textContent = val.length ? labels[score - 1] || '' : '';
    label.style.color = score > 0 ? colors[score - 1] : '#94a3b8';
});
</script>
@endpush
