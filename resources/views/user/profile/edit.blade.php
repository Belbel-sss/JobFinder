@extends('layouts.user')

@section('title', 'Profil Saya - JobFinder')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Profil Saya</h3>
        <p class="text-muted mb-0">
            Kelola informasi pribadi untuk kebutuhan melamar pekerjaan.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form action="{{ route('user.profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <h5 class="fw-bold mb-3">Informasi Akun</h5>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $user->name) }}"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email', $user->email) }}"
                           required>
                </div>

                <hr>

                <h5 class="fw-bold mb-3">Informasi Pribadi</h5>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nomor Telepon</label>
                    <input type="text"
                           name="phone"
                           class="form-control"
                           value="{{ old('phone', $profile?->phone) }}"
                           placeholder="Masukkan nomor telepon">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat</label>
                    <textarea name="address"
                              class="form-control"
                              rows="3"
                              placeholder="Masukkan alamat lengkap">{{ old('address', $profile?->address) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Pendidikan Terakhir</label>
                    <input type="text"
                           name="education"
                           class="form-control"
                           value="{{ old('education', $profile?->education) }}"
                           placeholder="Contoh: S1 Teknik Informatika">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Keahlian</label>
                    <textarea name="skills"
                              class="form-control"
                              rows="4"
                              placeholder="Contoh: Microsoft Office, Laravel, PHP, MySQL">{{ old('skills', $profile?->skills) }}</textarea>
                    <small class="text-muted">
                        Tuliskan keahlian yang relevan dengan pekerjaan yang ingin dilamar.
                    </small>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('user.dashboard') }}"
                       class="btn btn-light">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
