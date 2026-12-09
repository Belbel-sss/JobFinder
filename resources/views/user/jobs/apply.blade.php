@extends('layouts.user')

@section('title', 'Kirim Lamaran - JobFinder')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <a href="{{ route('user.jobs.show', $job->id) }}"
           class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Detail Lowongan
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="mb-4">
                <h2 class="fw-bold">Form Pengajuan Lamaran</h2>
                <p class="text-muted">
                    Lengkapi informasi berikut untuk mengirim lamaran pekerjaan.
                </p>
            </div>

            {{-- Informasi Lowongan --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold">{{ $job->title }}</h5>

                    <p class="text-muted mb-2">
                        <i class="bi bi-building"></i>
                        {{ $job->company->name ?? 'Perusahaan' }}
                    </p>

                    <p class="text-muted mb-0">
                        <i class="bi bi-geo-alt"></i>
                        {{ $job->location }}
                    </p>
                </div>
            </div>

            {{-- Form Lamaran --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <form action="{{ route('user.jobs.submit', $job->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Nama Pelamar
                            </label>

                            <input type="text"
                                   class="form-control"
                                   value="{{ auth()->user()->name }}"
                                   readonly>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Email Pelamar
                            </label>

                            <input type="email"
                                   class="form-control"
                                   value="{{ auth()->user()->email }}"
                                   readonly>

                            <small class="text-muted">
                                Informasi email diambil dari akun JobFinder Anda.
                            </small>
                        </div>

                        {{-- Nomor WhatsApp --}}
                        <div class="mb-4">
                            <label for="whatsapp_number" class="form-label fw-semibold">
                                Nomor WhatsApp
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="tel"
                                name="whatsapp_number"
                                id="whatsapp_number"
                                value="{{ old('whatsapp_number') }}"
                                class="form-control @error('whatsapp_number') is-invalid @enderror"
                                placeholder="Contoh: 081234567890"
                                maxlength="20"
                                required
                            >

                            @error('whatsapp_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="text-muted">
                                Pastikan nomor WhatsApp aktif dan dapat dihubungi.
                                Pihak perusahaan atau Admin dapat menggunakan nomor ini
                                untuk menyampaikan informasi tahapan seleksi.
                            </small>
                        </div>

                        <div class="mb-4">
                            <label for="cover_letter" class="form-label fw-semibold">
                                Surat Lamaran
                            </label>

                            <textarea
                                name="cover_letter"
                                id="cover_letter"
                                rows="6"
                                class="form-control @error('cover_letter') is-invalid @enderror"
                                placeholder="Tuliskan alasan dan ketertarikan kamu terhadap pekerjaan ini..."
                            >{{ old('cover_letter') }}</textarea>

                            @error('cover_letter')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="text-muted">
                                Bagian ini boleh dikosongkan.
                            </small>
                        </div>

                        <div class="mb-4">
                            <label for="cv" class="form-label fw-semibold">
                                Unggah CV (PDF)
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="file"
                                name="cv"
                                id="cv"
                                accept=".pdf,application/pdf"
                                class="form-control @error('cv') is-invalid @enderror"
                                required
                            >

                            @error('cv')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="text-muted">
                                Format PDF, ukuran maksimal 2 MB.
                            </small>
                        </div>

                        <div class="alert alert-info small">
                            <i class="bi bi-info-circle me-1"></i>
                            Pastikan informasi kontak dan CV yang kamu unggah sudah benar.
                            Jika lamaran diterima, pihak perusahaan atau Admin akan
                            menghubungi Anda melalui WhatsApp atau email.
                        </div>

                        <div class="d-flex justify-content-between gap-2">
                            <a href="{{ route('user.jobs.show', $job->id) }}"
                               class="btn btn-outline-secondary">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-dark">
                                <i class="bi bi-send"></i>
                                Kirim Lamaran
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
