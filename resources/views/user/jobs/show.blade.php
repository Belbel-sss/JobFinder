@extends('layouts.user')

@section('title', 'Detail Lowongan - JobFinder')

@section('content')

@php
    // Memeriksa apakah user sudah melamar lowongan ini
    $application = auth()->user()
        ->applications()
        ->where('job_id', $job->id)
        ->latest()
        ->first();

    $hasApplied = $application !== null;
@endphp

<div class="container py-4 job-detail-page">

    {{-- TOMBOL KEMBALI --}}
    <div class="mb-4">
        <a href="{{ $hasApplied ? route('user.applications.index') : route('user.jobs.index') }}"
           class="back-link">
            <i class="bi bi-arrow-left"></i>
            {{ $hasApplied ? 'Kembali ke Lamaran Saya' : 'Kembali ke Daftar Lowongan' }}
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- HEADER LOWONGAN --}}
    <section class="job-detail-hero mb-4">
        <div class="job-detail-hero-content">

            <div class="job-detail-tags">
                <span class="job-category-tag">
                    <i class="bi bi-grid me-1"></i>
                    {{ $job->category->name ?? 'Umum' }}
                </span>

                <span class="job-type-tag">
                    {{ $job->employment_type }}
                </span>
            </div>

            <h1>{{ $job->title }}</h1>

            <div class="job-company-heading">
                <div class="company-heading-icon">
                    <i class="bi bi-building"></i>
                </div>

                <span>{{ $job->company->name ?? 'Perusahaan' }}</span>
            </div>

            <div class="job-hero-meta">
                <span>
                    <i class="bi bi-geo-alt"></i>
                    {{ $job->location }}
                </span>

                <span>
                    <i class="bi bi-calendar3"></i>
                    @if($job->deadline)
                        Batas: {{ \Carbon\Carbon::parse($job->deadline)->format('d M Y') }}
                    @else
                        Tanpa batas pendaftaran
                    @endif
                </span>
            </div>

        </div>

        <div class="job-detail-hero-decoration">
            <div class="hero-decoration-circle"></div>
            <i class="bi bi-briefcase-fill"></i>
        </div>
    </section>

    {{-- INFORMASI RINGKAS --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="job-info-card">
                <div class="job-info-icon">
                    <i class="bi bi-geo-alt"></i>
                </div>
                <div>
                    <span>LOKASI PEKERJAAN</span>
                    <h3>{{ $job->location }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="job-info-card">
                <div class="job-info-icon">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div>
                    <span>KISARAN GAJI</span>
                    <h3>
                        @if($job->salary_min && $job->salary_max)
                            Rp{{ number_format($job->salary_min, 0, ',', '.') }}
                            - Rp{{ number_format($job->salary_max, 0, ',', '.') }}
                        @elseif($job->salary_min)
                            Mulai Rp{{ number_format($job->salary_min, 0, ',', '.') }}
                        @elseif($job->salary_max)
                            Hingga Rp{{ number_format($job->salary_max, 0, ',', '.') }}
                        @else
                            Tidak dicantumkan
                        @endif
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="job-info-card">
                <div class="job-info-icon">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div>
                    <span>BATAS PENDAFTARAN</span>
                    <h3>
                        @if($job->deadline)
                            {{ \Carbon\Carbon::parse($job->deadline)->format('d M Y') }}
                        @else
                            Tidak ditentukan
                        @endif
                    </h3>
                </div>
            </div>
        </div>

    </div>

    {{-- STATUS LAMARAN ATAU TOMBOL MELAMAR --}}
    @if($hasApplied)

        <section class="application-status-banner mb-4">

            <div class="application-status-icon">
                @if($application->status === 'accepted')
                    <i class="bi bi-check-circle-fill"></i>
                @elseif($application->status === 'rejected')
                    <i class="bi bi-x-circle-fill"></i>
                @elseif($application->status === 'reviewed')
                    <i class="bi bi-eye-fill"></i>
                @else
                    <i class="bi bi-send-check-fill"></i>
                @endif
            </div>

            <div class="application-status-content">
                <span class="application-status-eyebrow">
                    STATUS PENDAFTARAN
                </span>

                @if($application->status === 'accepted')
                    <h2>Selamat! Lamaran Anda Diterima</h2>
                    <p>
                        Lamaran Anda telah diterima. Pantau WhatsApp dan email
                        Anda untuk mendapatkan informasi tahapan seleksi
                        berikutnya, termasuk jadwal wawancara apabila diperlukan.
                    </p>

                @elseif($application->status === 'rejected')
                    <h2>Lamaran Belum Dapat Diterima</h2>
                    <p>
                        Terima kasih telah melamar. Jangan menyerah dan tetap
                        semangat mencari peluang karier lainnya.
                    </p>

                @elseif($application->status === 'reviewed')
                    <h2>Lamaran Sedang Ditinjau</h2>
                    <p>
                        Lamaran Anda sedang diperiksa oleh pihak rekrutmen.
                        Silakan menunggu informasi perkembangan selanjutnya.
                    </p>

                @else
                    <h2>Lamaran Sudah Dikirim</h2>
                    <p>
                        Lamaran Anda telah berhasil dikirim. Silakan menunggu
                        proses seleksi dari pihak perusahaan.
                    </p>
                @endif

                <div class="application-status-bottom">
                    <span class="application-status-pill
                        @if($application->status === 'accepted') pill-accepted
                        @elseif($application->status === 'rejected') pill-rejected
                        @elseif($application->status === 'reviewed') pill-reviewed
                        @else pill-pending
                        @endif">

                        @if($application->status === 'accepted')
                            <i class="bi bi-check-circle-fill"></i> Diterima
                        @elseif($application->status === 'rejected')
                            <i class="bi bi-x-circle-fill"></i> Ditolak
                        @elseif($application->status === 'reviewed')
                            <i class="bi bi-eye"></i> Sedang Ditinjau
                        @else
                            <i class="bi bi-clock-history"></i> Menunggu
                        @endif

                    </span>

                
                </div>
            </div>

        </section>

    @else

        <section class="job-apply-banner mb-4">
            <div>
                <span class="apply-eyebrow">YOUR NEXT OPPORTUNITY</span>
                <h2>Siap Memulai Langkah Karier Berikutnya?</h2>
                <p>
                    Kirimkan CV dan lamaranmu untuk kesempatan bergabung
                    dengan perusahaan ini.
                </p>
            </div>

            @if(!$job->deadline || \Carbon\Carbon::parse($job->deadline)->isFuture() || \Carbon\Carbon::parse($job->deadline)->isToday())
                <a href="{{ route('user.jobs.apply', $job->id) }}"
                   class="apply-main-button">
                    Lamar Sekarang
                    <i class="bi bi-arrow-right"></i>
                </a>
            @else
                <span class="deadline-closed">
                    <i class="bi bi-calendar-x me-1"></i>
                    Pendaftaran Ditutup
                </span>
            @endif
        </section>

    @endif

    {{-- DESKRIPSI DAN INFORMASI PERUSAHAAN --}}
    <div class="row g-4">

        <div class="col-lg-8">

            {{-- DESKRIPSI --}}
            <section class="detail-content-card mb-4">
                <div class="detail-section-heading">
                    <div class="detail-heading-icon">
                        <i class="bi bi-file-text"></i>
                    </div>
                    <div>
                        <h2>Deskripsi Pekerjaan</h2>
                        <p>Informasi mengenai posisi yang ditawarkan.</p>
                    </div>
                </div>

                <div class="detail-body-text">
                    {{ $job->description }}
                </div>
            </section>

        </div>

        {{-- INFORMASI PERUSAHAAN --}}
        <div class="col-lg-4">
            <aside class="company-detail-card">

                <div class="company-detail-heading">
                    <div class="company-detail-icon">
                        <i class="bi bi-buildings"></i>
                    </div>
                    <div>
                        <h2>Informasi Perusahaan</h2>
                        <p>Tentang pemberi kerja.</p>
                    </div>
                </div>

                <h3>{{ $job->company->name ?? 'Perusahaan' }}</h3>

                @if($job->company)

                    @if($job->company->description)
                        <p class="company-description">
                            {{ $job->company->description }}
                        </p>
                    @endif

                    <div class="company-contact-list">

                        @if($job->company->address)
                            <div class="company-contact-item">
                                <i class="bi bi-geo-alt"></i>
                                <span>{{ $job->company->address }}</span>
                            </div>
                        @endif

                        @if($job->company->email)
                            <div class="company-contact-item">
                                <i class="bi bi-envelope"></i>
                                <span>{{ $job->company->email }}</span>
                            </div>
                        @endif

                        @if($job->company->website)
                            <div class="company-contact-item">
                                <i class="bi bi-globe"></i>
                                <a href="{{ $job->company->website }}"
                                   target="_blank"
                                   rel="noopener noreferrer">
                                    Website Perusahaan
                                    <i class="bi bi-box-arrow-up-right ms-1"></i>
                                </a>
                            </div>
                        @endif

                    </div>
                @endif

                <div class="company-card-footer">
                    <i class="bi bi-shield-check"></i>
                    Informasi perusahaan pada JobFinder
                </div>

            </aside>
        </div>

    </div>

    {{-- CTA BAWAH HANYA UNTUK YANG BELUM MELAMAR --}}
    @if(!$hasApplied && (!$job->deadline || \Carbon\Carbon::parse($job->deadline)->isFuture() || \Carbon\Carbon::parse($job->deadline)->isToday()))

        <div class="job-bottom-cta mt-4">
            <div>
                <h3>Jangan lewatkan kesempatan ini!</h3>
                <p>Persiapkan CV terbaikmu dan ajukan lamaran sekarang.</p>
            </div>

            <a href="{{ route('user.jobs.apply', $job->id) }}"
               class="apply-bottom-button">
                Lamar Pekerjaan
                <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

    @endif

</div>
@endsection

@push('styles')
<style>
    .job-detail-page {
        padding-bottom: 40px;
    }

    /* BACK LINK */
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: #737895;
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
        transition: .2s;
    }

    .back-link:hover {
        color: #4658B2;
        transform: translateX(-3px);
    }

    /* HERO */
    .job-detail-hero {
        position: relative;
        overflow: hidden;
        min-height: 260px;
        display: flex;
        align-items: center;
        padding: 42px;
        border-radius: 22px;
        color: #fff;
        background: linear-gradient(115deg, #20245B 0%, #3547A5 55%, #6476D9 100%);
        box-shadow: 0 14px 35px rgba(53,71,165,.16);
    }

    .job-detail-hero-content {
        position: relative;
        z-index: 2;
        max-width: 720px;
    }

    .job-detail-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-bottom: 17px;
    }

    .job-category-tag,
    .job-type-tag {
        padding: 8px 13px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 750;
    }

    .job-category-tag {
        color: #fff;
        border: 1px solid rgba(255,255,255,.25);
        background: rgba(255,255,255,.12);
    }

    .job-type-tag {
        color: #25294A;
        background: #E5E7FF;
    }

    .job-detail-hero h1 {
        max-width: 650px;
        color: #fff;
        font-size: clamp(28px, 3vw, 38px);
        font-weight: 800;
        line-height: 1.3;
        margin-bottom: 16px;
    }

    .job-company-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        color: #E4E7FF;
        font-size: 14px;
        font-weight: 650;
        margin-bottom: 20px;
    }

    .company-heading-icon {
        width: 37px;
        height: 37px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        color: #fff;
        background: rgba(255,255,255,.15);
        font-size: 17px;
    }

    .job-hero-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 12px 24px;
        color: #DDE2FF;
        font-size: 12px;
    }

    .job-hero-meta i {
        margin-right: 5px;
    }

    .job-detail-hero-decoration {
        position: absolute;
        top: 0;
        right: 45px;
        bottom: 0;
        width: 230px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(255,255,255,.18);
    }

    .job-detail-hero-decoration > i {
        position: relative;
        z-index: 1;
        font-size: 105px;
        transform: rotate(-12deg);
    }

    .hero-decoration-circle {
        position: absolute;
        width: 190px;
        height: 190px;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 50%;
        background: rgba(255,255,255,.05);
        box-shadow: 0 0 0 22px rgba(255,255,255,.025);
    }

    /* JOB INFO */
    .job-info-card {
        height: 100%;
        min-height: 100px;
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 20px;
        border: 1px solid #E7E8F2;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 4px 16px rgba(32,36,91,.035);
        transition: .2s;
    }

    .job-info-card:hover {
        border-color: #D2D7F5;
        transform: translateY(-3px);
    }

    .job-info-icon {
        width: 47px;
        height: 47px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        color: #4658B2;
        background: #F0F0FB;
        font-size: 20px;
    }

    .job-info-card span {
        display: block;
        color: #9296AA;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .8px;
        margin-bottom: 7px;
    }

    .job-info-card h3 {
        color: #25294A;
        font-size: 13px;
        font-weight: 750;
        line-height: 1.6;
        margin: 0;
        overflow-wrap: anywhere;
    }

    /* APPLY BANNER */
    .job-apply-banner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 22px;
        padding: 26px 30px;
        border: 1px solid #E2E4F6;
        border-radius: 16px;
        background: linear-gradient(120deg, #F4F3FA 0%, #ECEBFA 55%, #E3E5FA 100%);
    }

    .apply-eyebrow {
        color: #6476D9;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.3px;
    }

    .job-apply-banner h2 {
        color: #25294A;
        font-size: 19px;
        font-weight: 800;
        margin: 7px 0;
    }

    .job-apply-banner p {
        color: #777D99;
        font-size: 13px;
        line-height: 1.7;
        margin: 0;
    }

    .apply-main-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        flex-shrink: 0;
        padding: 14px 21px;
        border-radius: 10px;
        color: #fff;
        background: linear-gradient(115deg, #3547A5, #6476D9);
        box-shadow: 0 5px 13px rgba(53,71,165,.17);
        font-size: 13px;
        font-weight: 750;
        text-decoration: none;
        transition: .2s;
    }

    .apply-main-button:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 17px rgba(53,71,165,.23);
    }

    .deadline-closed {
        display: inline-flex;
        align-items: center;
        padding: 12px 16px;
        border-radius: 10px;
        color: #A34B4B;
        background: #FCEAEA;
        font-size: 12px;
        font-weight: 750;
    }

    /* APPLICATION STATUS */
    .application-status-banner {
        display: flex;
        align-items: flex-start;
        gap: 19px;
        padding: 25px 27px;
        border: 1px solid #DCE1F5;
        border-radius: 17px;
        background: linear-gradient(120deg, #F7F7FC, #ECEEFB);
        box-shadow: 0 5px 18px rgba(32,36,91,.035);
    }

    .application-status-icon {
        width: 52px;
        height: 52px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        color: #4658B2;
        background: #E2E6FC;
        font-size: 24px;
    }

    .application-status-content {
        flex: 1;
        min-width: 0;
    }

    .application-status-eyebrow {
        color: #6476D9;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
    }

    .application-status-content h2 {
        color: #25294A;
        font-size: 19px;
        font-weight: 800;
        margin: 6px 0 8px;
    }

    .application-status-content p {
        color: #737895;
        font-size: 13px;
        line-height: 1.8;
        margin-bottom: 15px;
    }

    .application-status-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .application-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 13px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 750;
    }

    .pill-pending {
        color: #B87521;
        background: #FFF1DC;
    }

    .pill-reviewed {
        color: #3C65B8;
        background: #E5EDFF;
    }

    .pill-accepted {
        color: #23845A;
        background: #DDF2E5;
    }

    .pill-rejected {
        color: #C04B57;
        background: #FFE5E7;
    }

    .application-history-link {
        color: #4658B2;
        font-size: 12px;
        font-weight: 750;
        text-decoration: none;
    }

    .application-history-link:hover {
        color: #20245B;
    }

    /* CONTENT CARDS */
    .detail-content-card,
    .company-detail-card {
        height: 100%;
        padding: 27px;
        border: 1px solid #E7E8F2;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 4px 16px rgba(32,36,91,.035);
    }

    .detail-section-heading,
    .company-detail-heading {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-bottom: 20px;
        margin-bottom: 20px;
        border-bottom: 1px solid #EFF0F7;
    }

    .detail-heading-icon,
    .company-detail-icon {
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        color: #4658B2;
        background: #F0F0FB;
        font-size: 20px;
    }

    .detail-section-heading h2,
    .company-detail-heading h2 {
        color: #25294A;
        font-size: 17px;
        font-weight: 800;
        margin: 0 0 5px;
    }

    .detail-section-heading p,
    .company-detail-heading p {
        color: #9296AA;
        font-size: 12px;
        margin: 0;
    }

    .detail-body-text {
        color: #656B87;
        font-size: 14px;
        line-height: 1.9;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .detail-empty-note {
        padding: 15px;
        border-radius: 10px;
        color: #777D99;
        background: #F7F7FC;
        font-size: 13px;
    }

    /* COMPANY */
    .company-detail-card {
        height: auto;
    }

    .company-detail-heading {
        align-items: flex-start;
    }

    .company-detail-card > h3 {
        color: #25294A;
        font-size: 18px;
        font-weight: 800;
        margin: 0 0 14px;
    }

    .company-description {
        color: #777D99;
        font-size: 13px;
        line-height: 1.8;
        margin-bottom: 20px;
        white-space: pre-line;
    }

    .company-contact-list {
        display: flex;
        flex-direction: column;
        gap: 17px;
    }

    .company-contact-item {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        color: #777D99;
        font-size: 13px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .company-contact-item > i {
        flex-shrink: 0;
        color: #6476D9;
        font-size: 16px;
    }

    .company-contact-item a {
        color: #4658B2;
        font-weight: 650;
        text-decoration: none;
    }

    .company-contact-item a:hover {
        color: #20245B;
    }

    .company-card-footer {
        display: flex;
        align-items: center;
        gap: 8px;
        padding-top: 18px;
        margin-top: 22px;
        border-top: 1px solid #EFF0F7;
        color: #9296AA;
        font-size: 11px;
    }

    .company-card-footer i {
        color: #6476D9;
    }

    /* BOTTOM CTA */
    .job-bottom-cta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 25px 28px;
        border-radius: 15px;
        color: #fff;
        background: linear-gradient(115deg, #20245B, #3547A5);
    }

    .job-bottom-cta h3 {
        font-size: 17px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .job-bottom-cta p {
        color: #DDE2FF;
        font-size: 12px;
        margin: 0;
    }

    .apply-bottom-button {
        flex-shrink: 0;
        padding: 12px 17px;
        border-radius: 9px;
        color: #3547A5;
        background: #fff;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        transition: .2s;
    }

    .apply-bottom-button:hover {
        color: #20245B;
        background: #E9EBFF;
        transform: translateY(-2px);
    }

    /* RESPONSIVE */
    @media(max-width: 767px) {
        .job-detail-hero {
            min-height: auto;
            padding: 30px 23px;
            border-radius: 18px;
        }

        .job-detail-hero-decoration {
            right: -100px;
            opacity: .2;
        }

        .job-detail-hero h1 {
            font-size: 27px;
        }

        .job-hero-meta {
            flex-direction: column;
            gap: 9px;
        }

        .job-apply-banner,
        .job-bottom-cta {
            align-items: flex-start;
            flex-direction: column;
            padding: 22px;
        }

        .apply-main-button,
        .apply-bottom-button {
            width: 100%;
            justify-content: center;
            text-align: center;
        }

        .deadline-closed {
            width: 100%;
            justify-content: center;
        }

        .application-status-banner {
            padding: 20px;
            gap: 13px;
        }

        .application-status-icon {
            width: 43px;
            height: 43px;
            font-size: 20px;
        }

        .application-status-content h2 {
            font-size: 16px;
        }

        .application-status-content p {
            font-size: 12px;
        }

        .application-status-bottom {
            align-items: flex-start;
            flex-direction: column;
        }

        .detail-content-card,
        .company-detail-card {
            padding: 21px;
        }

        .detail-body-text {
            font-size: 13px;
        }
    }
</style>
@endpush
