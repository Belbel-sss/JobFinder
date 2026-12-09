@extends('layouts.admin')

@section('title', 'Dashboard')
@section('topbar-title', 'Dashboard')

@push('styles')
<style>
    /* DASHBOARD HERO */

    .dashboard-hero {
        background: linear-gradient(
            115deg,
            #20245B 0%,
            #3547A5 58%,
            #6476D9 100%
        );
        border-radius: 18px;
        padding: 30px;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 28px;
        box-shadow: 0 10px 25px rgba(53,71,165,.16);
    }

    .dashboard-hero::before {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
        right: -55px;
        top: -105px;
    }

    .dashboard-hero::after {
        content: "";
        position: absolute;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
        right: 105px;
        bottom: -105px;
    }

    .hero-content {
        position: relative;
        z-index: 1;
    }

    .hero-label {
        color: #DDE1FF;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .hero-title {
        font-size: 26px;
        font-weight: 750;
        margin-bottom: 8px;
    }

    .hero-description {
        color: #E2E5FF;
        font-size: 14px;
        margin-bottom: 0;
    }

    .hero-icon {
        font-size: 65px;
        color: rgba(255,255,255,.85);
        position: relative;
        z-index: 1;
    }

    /* STATISTIC CARDS */

    .dashboard-stat {
        background: white;
        border: 1px solid #E7E8F2;
        border-radius: 15px;
        padding: 20px;
        height: 100%;
        transition: .25s ease;
        position: relative;
        overflow: hidden;
    }

    .dashboard-stat:hover {
        transform: translateY(-4px);
        box-shadow: 0 9px 22px rgba(53,71,165,.09);
    }

    .dashboard-stat-icon {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        margin-bottom: 16px;
    }

    .dashboard-stat-number {
        color: #20245B;
        font-size: 28px;
        font-weight: 750;
        margin-bottom: 3px;
    }

    .dashboard-stat-label {
        color: #777C98;
        font-size: 13px;
    }

    .stat-purple .dashboard-stat-icon {
        background: #EEEEFF;
        color: #3547A5;
    }

    .stat-blue .dashboard-stat-icon {
        background: #E9EDFF;
        color: #4C60C3;
    }

    .stat-lavender .dashboard-stat-icon {
        background: #F0EDFF;
        color: #7868C9;
    }

    .stat-indigo .dashboard-stat-icon {
        background: #E9EAFE;
        color: #555BC1;
    }

    .stat-soft .dashboard-stat-icon {
        background: #E9F0FF;
        color: #6476D9;
    }

    /* SECTION */

    .dashboard-section-title {
        color: #25294A;
        font-size: 16px;
        font-weight: 750;
    }

    .dashboard-section-subtitle {
        color: #8589A2;
        font-size: 13px;
    }

    .dashboard-status-card {
        background: #FAFAFE;
        border: 1px solid #E9E9F3;
        border-radius: 12px;
        padding: 17px;
        height: 100%;
        transition: .2s ease;
    }

    .dashboard-status-card:hover {
        border-color: #C8CDF0;
        background: #F7F7FE;
    }

    .status-number {
        font-size: 26px;
        font-weight: 750;
        margin-bottom: 0;
    }

    .status-pending {
        color: #C18A24;
    }

    .status-reviewed {
        color: #5266C4;
    }

    .status-accepted {
        color: #24845D;
    }

    .status-rejected {
        color: #C45165;
    }

    .dashboard-job-status {
        background: linear-gradient(120deg, #F5F4FC, #ECEEFC);
        border: 1px solid #E5E6F4;
        border-radius: 13px;
        padding: 20px;
    }

    /* MANAGEMENT CARDS */

    .management-link {
        display: block;
        text-decoration: none;
        background: white;
        border: 1px solid #E7E8F2;
        border-radius: 13px;
        padding: 20px;
        height: 100%;
        transition: .25s ease;
    }

    .management-link:hover {
        transform: translateY(-4px);
        border-color: #C4C9EF;
        box-shadow: 0 8px 20px rgba(53,71,165,.08);
    }

    .management-icon {
        width: 47px;
        height: 47px;
        border-radius: 13px;
        background: linear-gradient(135deg, #EEEEFF, #DDE2FF);
        color: #3547A5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 15px;
    }

    .management-link h6 {
        color: #25294A;
        font-weight: 700;
    }

    .management-link p {
        color: #8589A2;
        font-size: 13px;
        margin-bottom: 0;
    }

    .dashboard-table-title {
        color: #303554;
        font-weight: 650;
    }

    @media (max-width: 576px) {
        .dashboard-hero {
            padding: 23px;
        }

        .hero-title {
            font-size: 22px;
        }

        .hero-icon {
            display: none;
        }

        .dashboard-stat {
            padding: 16px;
        }

        .dashboard-stat-number {
            font-size: 24px;
        }
    }
</style>
@endpush

@section('content')

{{-- BANNER SAMBUTAN --}}
<div class="dashboard-hero">
    <div class="row align-items-center">
        <div class="col-md-9 hero-content">
            <div class="hero-label">
                ADMINISTRATOR PANEL
            </div>

            <h3 class="hero-title">
                Selamat Datang, {{ auth()->user()->name }}!
            </h3>

            <p class="hero-description">
                Kelola informasi perusahaan, lowongan pekerjaan,
                dan lamaran kandidat melalui dashboard JobFinder.
            </p>
        </div>

        <div class="col-md-3 text-md-end">
            <i class="bi bi-grid-1x2-fill hero-icon"></i>
        </div>
    </div>
</div>

{{-- STATISTIK UTAMA --}}
<div class="row g-3 mb-4">

    <div class="col-6 col-lg">
        <div class="dashboard-stat stat-purple">
            <div class="dashboard-stat-icon">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="dashboard-stat-number">{{ $totalUsers }}</div>
            <div class="dashboard-stat-label">Total Pengguna</div>
        </div>
    </div>

    <div class="col-6 col-lg">
        <div class="dashboard-stat stat-blue">
            <div class="dashboard-stat-icon">
                <i class="bi bi-building"></i>
            </div>
            <div class="dashboard-stat-number">{{ $totalCompanies }}</div>
            <div class="dashboard-stat-label">Perusahaan</div>
        </div>
    </div>

    <div class="col-6 col-lg">
        <div class="dashboard-stat stat-lavender">
            <div class="dashboard-stat-icon">
                <i class="bi bi-tags-fill"></i>
            </div>
            <div class="dashboard-stat-number">{{ $totalCategories }}</div>
            <div class="dashboard-stat-label">Kategori</div>
        </div>
    </div>

    <div class="col-6 col-lg">
        <div class="dashboard-stat stat-indigo">
            <div class="dashboard-stat-icon">
                <i class="bi bi-briefcase-fill"></i>
            </div>
            <div class="dashboard-stat-number">{{ $totalJobs }}</div>
            <div class="dashboard-stat-label">Lowongan Kerja</div>
        </div>
    </div>

    <div class="col-6 col-lg">
        <div class="dashboard-stat stat-soft">
            <div class="dashboard-stat-icon">
                <i class="bi bi-file-earmark-text-fill"></i>
            </div>
            <div class="dashboard-stat-number">{{ $totalApplications }}</div>
            <div class="dashboard-stat-label">Lamaran Masuk</div>
        </div>
    </div>

</div>

{{-- STATUS LAMARAN --}}
<div class="content-card mb-4">

    <div class="content-card-header">
        <h5 class="dashboard-section-title mb-1">
            Status Lamaran
        </h5>
        <p class="dashboard-section-subtitle mb-0">
            Ringkasan perkembangan lamaran pekerjaan.
        </p>
    </div>

    <div class="content-card-body">
        <div class="row g-3">

            <div class="col-6 col-lg-3">
                <div class="dashboard-status-card">
                    <div class="text-secondary small mb-2">
                        Menunggu
                    </div>
                    <h3 class="status-number status-pending">
                        {{ $pendingApplications }}
                    </h3>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="dashboard-status-card">
                    <div class="text-secondary small mb-2">
                        Sedang Ditinjau
                    </div>
                    <h3 class="status-number status-reviewed">
                        {{ $reviewedApplications }}
                    </h3>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="dashboard-status-card">
                    <div class="text-secondary small mb-2">
                        Diterima
                    </div>
                    <h3 class="status-number status-accepted">
                        {{ $acceptedApplications }}
                    </h3>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="dashboard-status-card">
                    <div class="text-secondary small mb-2">
                        Ditolak
                    </div>
                    <h3 class="status-number status-rejected">
                        {{ $rejectedApplications }}
                    </h3>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- STATUS LOWONGAN --}}
<div class="content-card mb-4">

    <div class="content-card-header">
        <h5 class="dashboard-section-title mb-1">
            Status Lowongan
        </h5>
        <p class="dashboard-section-subtitle mb-0">
            Ringkasan publikasi lowongan pekerjaan.
        </p>
    </div>

    <div class="content-card-body">
        <div class="row g-3">

            <div class="col-md-6">
                <div class="dashboard-job-status">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-secondary small">
                            Dipublikasikan
                        </span>
                        <span class="badge bg-success">
                            Published
                        </span>
                    </div>

                    <h3 class="fw-bold mt-3 mb-0" style="color:#3547A5;">
                        {{ $publishedJobs }}
                    </h3>
                </div>
            </div>

            <div class="col-md-6">
                <div class="dashboard-job-status">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-secondary small">
                            Draf
                        </span>
                        <span class="badge bg-secondary">
                            Draft
                        </span>
                    </div>

                    <h3 class="fw-bold mt-3 mb-0" style="color:#6476D9;">
                        {{ $draftJobs }}
                    </h3>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- LAMARAN TERBARU --}}
<div class="content-card mb-4">

    <div class="content-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5 class="dashboard-section-title mb-1">
                Lamaran Terbaru
            </h5>
            <p class="dashboard-section-subtitle mb-0">
                Lima lamaran pekerjaan yang terakhir masuk.
            </p>
        </div>

        <a href="{{ route('admin.applications.index') }}"
           class="btn btn-outline-primary btn-sm">
            Lihat Semua
            <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="content-card-body">
        <div class="table-responsive">
            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>Pelamar</th>
                        <th>Lowongan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($latestApplications as $application)
                        <tr>
                            <td>
                                <div class="dashboard-table-title">
                                    {{ $application->user->name ?? 'Pengguna tidak tersedia' }}
                                </div>
                                <small class="text-secondary">
                                    {{ $application->user->email ?? '-' }}
                                </small>
                            </td>

                            <td>
                                <div class="dashboard-table-title">
                                    {{ $application->job->title ?? 'Lowongan tidak tersedia' }}
                                </div>
                                <small class="text-secondary">
                                    {{ $application->job->company->name ?? '-' }}
                                </small>
                            </td>

                            <td>
                                {{ $application->applied_at
                                    ? $application->applied_at->format('d M Y')
                                    : $application->created_at->format('d M Y') }}
                            </td>

                            <td>
                                @if($application->status === 'pending')
                                    <span class="badge bg-warning text-dark">
                                        Menunggu
                                    </span>
                                @elseif($application->status === 'reviewed')
                                    <span class="badge bg-info text-dark">
                                        Ditinjau
                                    </span>
                                @elseif($application->status === 'accepted')
                                    <span class="badge bg-success">
                                        Diterima
                                    </span>
                                @elseif($application->status === 'rejected')
                                    <span class="badge bg-danger">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ ucfirst($application->status) }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4"
                                class="text-center text-secondary py-4">
                                Belum ada lamaran yang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
</div>

{{-- LOWONGAN TERBARU --}}
<div class="content-card mb-4">

    <div class="content-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5 class="dashboard-section-title mb-1">
                Lowongan Terbaru
            </h5>
            <p class="dashboard-section-subtitle mb-0">
                Lima lowongan pekerjaan yang terakhir ditambahkan.
            </p>
        </div>

        <a href="{{ route('admin.jobs.index') }}"
           class="btn btn-outline-primary btn-sm">
            Kelola Lowongan
            <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="content-card-body">
        <div class="table-responsive">
            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>Posisi</th>
                        <th>Perusahaan</th>
                        <th>Kategori</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($latestJobs as $job)
                        <tr>
                            <td class="dashboard-table-title">
                                {{ $job->title }}
                            </td>

                            <td>
                                {{ $job->company->name ?? '-' }}
                            </td>

                            <td>
                                {{ $job->category->name ?? '-' }}
                            </td>

                            <td>
                                @if($job->status === 'published')
                                    <span class="badge bg-success">
                                        Published
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ ucfirst($job->status) }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4"
                                class="text-center text-secondary py-4">
                                Belum ada lowongan pekerjaan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
</div>

{{-- MENU MANAJEMEN --}}
<div class="content-card">

    <div class="content-card-header">
        <h5 class="dashboard-section-title mb-1">
            Manajemen JobFinder
        </h5>
        <p class="dashboard-section-subtitle mb-0">
            Akses cepat untuk mengelola data website.
        </p>
    </div>

    <div class="content-card-body">
        <div class="row g-3">

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('admin.categories.index') }}"
                   class="management-link">
                    <div class="management-icon">
                        <i class="bi bi-tags-fill"></i>
                    </div>
                    <h6>Kelola Kategori</h6>
                    <p>
                        Tambah, ubah, dan hapus kategori pekerjaan.
                    </p>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('admin.companies.index') }}"
                   class="management-link">
                    <div class="management-icon">
                        <i class="bi bi-building"></i>
                    </div>
                    <h6>Kelola Perusahaan</h6>
                    <p>
                        Kelola informasi perusahaan penyedia pekerjaan.
                    </p>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('admin.jobs.index') }}"
                   class="management-link">
                    <div class="management-icon">
                        <i class="bi bi-briefcase-fill"></i>
                    </div>
                    <h6>Kelola Lowongan</h6>
                    <p>
                        Tambah, ubah, dan atur publikasi lowongan.
                    </p>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('admin.applications.index') }}"
                   class="management-link">
                    <div class="management-icon">
                        <i class="bi bi-file-earmark-text-fill"></i>
                    </div>
                    <h6>Kelola Lamaran</h6>
                    <p>
                        Periksa data pelamar dan perbarui status lamaran.
                    </p>
                </a>
            </div>

        </div>
    </div>
</div>

@endsection
