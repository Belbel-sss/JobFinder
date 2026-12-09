@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-1">
        <div class="page-heading">Detail Lamaran</div>

        <a href="{{ route('admin.applications.index') }}"
           class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    <p class="page-subtitle mb-4">
        Informasi lengkap pelamar dan dokumen yang dikirimkan.
    </p>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        <div class="col-lg-8">

            {{-- INFORMASI LOWONGAN --}}
            <div class="content-card mb-4">
                <div class="content-card-header">
                    <h5 class="mb-0">Informasi Lowongan</h5>
                </div>

                <div class="content-card-body">
                    <div class="mb-3">
                        <small class="text-muted">Posisi</small>
                        <div class="fw-semibold">
                            {{ $application->job->title ?? '-' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Perusahaan</small>
                        <div>
                            {{ $application->job->company->name ?? '-' }}
                        </div>
                    </div>

                    <div>
                        <small class="text-muted">Kategori</small>
                        <div>
                            {{ $application->job->category->name ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- INFORMASI KONTAK PELAMAR --}}
            <div class="content-card mb-4">
                <div class="content-card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-person-lines-fill me-2 text-primary"></i>
                        Informasi Kontak Pelamar
                    </h5>
                </div>

                <div class="content-card-body">

                    <div class="mb-3">
                        <small class="text-muted">Nama Pelamar</small>
                        <div class="fw-semibold">
                            {{ $application->user->name ?? '-' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Email</small>
                        <div>
                            @if ($application->user && $application->user->email)
                                <a href="mailto:{{ $application->user->email }}"
                                   class="text-decoration-none">
                                    <i class="bi bi-envelope me-1"></i>
                                    {{ $application->user->email }}
                                </a>
                            @else
                                -
                            @endif
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Nomor WhatsApp</small>

                        <div class="fw-semibold">
                            @if ($application->whatsapp_number)
                                <i class="bi bi-whatsapp text-success me-1"></i>
                                {{ $application->whatsapp_number }}
                            @else
                                <span class="text-muted">
                                    Belum tersedia (lamaran lama)
                                </span>
                            @endif
                        </div>
                    </div>

                    @if ($application->whatsapp_number)
                        @php
                            $waNumber = preg_replace(
                                '/[^0-9]/',
                                '',
                                $application->whatsapp_number
                            );

                            if (str_starts_with($waNumber, '0')) {
                                $waNumber = '62' . substr($waNumber, 1);
                            }

                            $waMessage = 'Halo ' .
                                ($application->user->name ?? 'Pelamar') .
                                ', kami dari tim rekrutmen JobFinder. Kami ingin menyampaikan informasi terkait lamaran pekerjaan Anda untuk posisi ' .
                                ($application->job->title ?? '') .
                                '. Apakah Anda bersedia berkomunikasi lebih lanjut?';
                        @endphp

                        <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode($waMessage) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn btn-success w-100">
                            <i class="bi bi-whatsapp me-2"></i>
                            Hubungi via WhatsApp
                        </a>
                    @else
                        <button type="button"
                                class="btn btn-secondary w-100"
                                disabled>
                            <i class="bi bi-whatsapp me-2"></i>
                            Nomor WhatsApp Belum Tersedia
                        </button>
                    @endif

                    <small class="text-muted d-block mt-2">
                        Tombol akan membuka WhatsApp dengan pesan awal.
                        Admin dapat memeriksa dan mengirim pesan secara manual.
                    </small>

                </div>
            </div>

            {{-- SURAT LAMARAN --}}
            <div class="content-card mb-4">
                <div class="content-card-header">
                    <h5 class="mb-0">Surat Lamaran</h5>
                </div>

                <div class="content-card-body">
                    @if ($application->cover_letter)
                        <div style="white-space: pre-line;">{{ $application->cover_letter }}</div>
                    @else
                        <p class="text-muted mb-0">
                            Pelamar tidak menyertakan surat lamaran.
                        </p>
                    @endif
                </div>
            </div>

            {{-- DOKUMEN PELAMAR --}}
            <div class="content-card">
                <div class="content-card-header">
                    <h5 class="mb-0">Dokumen Pelamar</h5>
                </div>

                <div class="content-card-body">
                    @forelse ($application->documents as $document)
                        <div class="d-flex justify-content-between align-items-center border rounded p-3 mb-2">
                            <div>
                                <div class="fw-semibold">
                                    <i class="bi bi-file-earmark-text me-2 text-primary"></i>
                                    {{ $document->file_name }}
                                </div>

                                <small class="text-muted">
                                    {{ $document->file_type ?? 'Tipe file tidak diketahui' }}

                                    @if ($document->file_size)
                                        · {{ number_format($document->file_size / 1024, 1) }} KB
                                    @endif
                                </small>
                            </div>

                            <a href="{{ route('admin.applications.documents.download', [
                                    'application' => $application->id,
                                    'document' => $document->id
                                ]) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-download me-1"></i>
                                Unduh
                            </a>
                        </div>
                    @empty
                        <p class="text-muted mb-0">
                            Belum ada dokumen yang dilampirkan.
                        </p>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- KOLOM STATUS --}}
        <div class="col-lg-4">

            <div class="content-card">
                <div class="content-card-header">
                    <h5 class="mb-0">Status Lamaran</h5>
                </div>

                <div class="content-card-body">

                    <p class="text-muted mb-2">Status saat ini:</p>

                    @if ($application->status === 'pending')
                        <span class="badge bg-warning text-dark fs-6">Menunggu</span>
                    @elseif ($application->status === 'reviewed')
                        <span class="badge bg-info text-dark fs-6">Sedang Ditinjau</span>
                    @elseif ($application->status === 'accepted')
                        <span class="badge bg-success fs-6">Diterima</span>
                    @elseif ($application->status === 'rejected')
                        <span class="badge bg-danger fs-6">Ditolak</span>
                    @else
                        <span class="badge bg-secondary fs-6">
                            {{ ucfirst($application->status) }}
                        </span>
                    @endif

                    <hr>

                    <form action="{{ route('admin.applications.updateStatus', $application->id) }}"
                          method="POST">
                        @csrf
                        @method('PATCH')

                        <label class="form-label fw-semibold">
                            Ubah Status Lamaran
                        </label>

                        <select name="status" class="form-select mb-3" required>
                            <option value="pending"
                                {{ $application->status === 'pending' ? 'selected' : '' }}>
                                Menunggu
                            </option>

                            <option value="reviewed"
                                {{ $application->status === 'reviewed' ? 'selected' : '' }}>
                                Sedang Ditinjau
                            </option>

                            <option value="accepted"
                                {{ $application->status === 'accepted' ? 'selected' : '' }}>
                                Diterima
                            </option>

                            <option value="rejected"
                                {{ $application->status === 'rejected' ? 'selected' : '' }}>
                                Ditolak
                            </option>
                        </select>

                        @error('status')
                            <div class="text-danger small mb-2">{{ $message }}</div>
                        @enderror

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-save me-1"></i>
                            Simpan Status
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
