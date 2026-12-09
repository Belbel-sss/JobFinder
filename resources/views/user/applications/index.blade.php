@extends('layouts.user')

@section('title', 'Lamaran Saya - JobFinder')

@section('content')
<div class="container py-4 application-page">

    {{-- HEADER --}}
    <section class="application-hero mb-4">
        <div class="application-hero-content">
            <span class="application-eyebrow">
                <i class="bi bi-file-earmark-check me-2"></i>
                MY APPLICATIONS
            </span>

            <h1>Perjalanan Kariermu <span>Dimulai di Sini.</span></h1>

            <p>
                Pantau setiap lamaran pekerjaan yang telah kamu kirim
                dan ikuti perkembangan proses rekrutmennya.
            </p>
        </div>

        <div class="application-hero-decoration">
            <div class="application-hero-circle"></div>
            <i class="bi bi-send-check-fill"></i>
        </div>
    </section>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- TOTAL LAMARAN --}}
    <section class="application-summary mb-4">
        <div class="summary-icon">
            <i class="bi bi-file-earmark-text"></i>
        </div>

        <div class="summary-content">
            <span>TOTAL LAMARAN TERKIRIM</span>
            <h2>{{ $applications->total() }}</h2>
            <p>Riwayat lamaran pekerjaan yang telah kamu kirim.</p>
        </div>

        <div class="summary-decoration">
            <i class="bi bi-briefcase-fill"></i>
        </div>
    </section>

    {{-- JUDUL DAFTAR --}}
    <section class="application-list-heading mb-3">
        <div>
            <span class="section-eyebrow">APPLICATION HISTORY</span>
            <h2>Riwayat Lamaran</h2>
            <p>Lihat informasi dan status setiap lamaran pekerjaanmu.</p>
        </div>

        <a href="{{ route('user.jobs.index') }}" class="find-job-link">
            <i class="bi bi-plus-circle me-1"></i>
            Cari Lowongan
        </a>
    </section>

    {{-- DAFTAR LAMARAN --}}
    @forelse($applications as $application)
        <article class="application-card mb-3">

            <div class="application-card-main">

                <div class="application-company-icon">
                    <i class="bi bi-building"></i>
                </div>

                <div class="application-information">
                    <span class="application-number">
                        LAMARAN #{{ $application->id }}
                    </span>

                    <h3>
                        {{ $application->job->title ?? 'Lowongan tidak tersedia' }}
                    </h3>

                    <p class="application-company">
                        {{ $application->job->company->name ?? 'Perusahaan tidak tersedia' }}
                    </p>

                    <div class="application-meta">
                        <span>
                            <i class="bi bi-geo-alt"></i>
                            {{ $application->job->location ?? '-' }}
                        </span>

                        <span>
                            <i class="bi bi-calendar3"></i>
                            Dilamar:
                            {{ $application->applied_at
                                ? $application->applied_at->format('d M Y')
                                : $application->created_at->format('d M Y') }}
                        </span>
                    </div>
                </div>

                {{-- STATUS --}}
                <div class="application-status">

                    @if($application->status === 'pending')
                        <span class="status-badge status-pending">
                            <i class="bi bi-clock-history"></i>
                            Menunggu
                        </span>
                        <small>Menunggu proses seleksi</small>

                    @elseif($application->status === 'reviewed')
                        <span class="status-badge status-reviewed">
                            <i class="bi bi-eye"></i>
                            Sedang Ditinjau
                        </span>
                        <small>Lamaran sedang diperiksa</small>

                    @elseif($application->status === 'accepted')
                        <span class="status-badge status-accepted">
                            <i class="bi bi-check-circle-fill"></i>
                            Diterima
                        </span>
                        <small>Selamat atas pencapaianmu!</small>

                    @elseif($application->status === 'rejected')
                        <span class="status-badge status-rejected">
                            <i class="bi bi-x-circle-fill"></i>
                            Ditolak
                        </span>
                        <small>Tetap semangat mencari peluang</small>

                    @else
                        <span class="status-badge status-other">
                            {{ ucfirst($application->status) }}
                        </span>
                        <small>Status lamaran</small>
                    @endif

                </div>

            </div>

            {{-- PEMBERITAHUAN JIKA LAMARAN DITERIMA --}}
            @if($application->status === 'accepted')
                <div class="accepted-notification">

                    <div class="accepted-notification-heading">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Selamat! Lamaran Anda Diterima</span>
                    </div>

                    <p>
                        Lamaran Anda telah diterima. Pihak perusahaan melalui
                        tim rekrutmen atau Administrator JobFinder akan
                        menghubungi Anda melalui WhatsApp atau email yang
                        telah dicantumkan untuk menyampaikan informasi
                        mengenai tahapan seleksi berikutnya, termasuk jadwal
                        wawancara apabila diperlukan.
                    </p>

                    <div class="accepted-contact-info">
                        <i class="bi bi-info-circle me-1"></i>
                        Pastikan nomor WhatsApp dan alamat email Anda tetap aktif.
                    </div>

                    @if($application->whatsapp_number)
                        <div class="accepted-whatsapp">
                            <i class="bi bi-whatsapp me-1"></i>
                            Nomor WhatsApp:
                            <strong>{{ $application->whatsapp_number }}</strong>
                        </div>
                    @endif

                </div>
            @endif

            {{-- FOOTER KARTU --}}
            <div class="application-card-footer">
                <span>
                    <i class="bi bi-shield-check me-1"></i>
                    Informasi status lamaran
                </span>

                <div class="application-card-actions">

                    @if($application->job && $application->job->status === 'published')
                        <a href="{{ route('user.jobs.show', $application->job->id) }}"
                           class="application-detail-link">
                            Lihat Lowongan
                            <i class="bi bi-arrow-up-right ms-1"></i>
                        </a>
                    @endif

                    @if(in_array($application->status, ['pending', 'reviewed']))
                        <form action="{{ route('user.applications.destroy', $application->id) }}"
                              method="POST"
                              onsubmit="return confirm('Apakah kamu yakin ingin menghapus lamaran ini? Data lamaran dan file CV yang diunggah juga akan dihapus.');">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="application-delete-button">
                                <i class="bi bi-trash3 me-1"></i>
                                Hapus Lamaran
                            </button>
                        </form>
                    @endif

                </div>
            </div>

        </article>

    @empty

        {{-- EMPTY STATE --}}
        <section class="application-empty">
            <div class="empty-icon">
                <i class="bi bi-file-earmark-x"></i>
            </div>

            <h3>Belum Ada Lamaran</h3>

            <p>
                Kamu belum mengirim lamaran pekerjaan.
                Temukan peluang yang sesuai dengan minat dan kemampuanmu
                untuk memulai perjalanan karier.
            </p>

            <a href="{{ route('user.jobs.index') }}" class="empty-action">
                <i class="bi bi-search me-2"></i>
                Jelajahi Lowongan
            </a>
        </section>

    @endforelse

    {{-- PAGINATION --}}
    @if($applications->hasPages())
        <div class="application-pagination mt-4">
            {{ $applications->links() }}
        </div>
    @endif

</div>
@endsection

@push('styles')
<style>
    .application-page {
        padding-bottom: 35px;
    }

    /* HERO */
    .application-hero {
        position: relative;
        overflow: hidden;
        min-height: 225px;
        display: flex;
        align-items: center;
        padding: 38px 42px;
        border-radius: 22px;
        color: #fff;
        background: linear-gradient(
            115deg,
            #20245B 0%,
            #3547A5 55%,
            #6476D9 100%
        );
        box-shadow: 0 14px 35px rgba(53,71,165,.16);
    }

    .application-hero-content {
        position: relative;
        z-index: 2;
        max-width: 650px;
    }

    .application-eyebrow {
        color: #DDE2FF;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
    }

    .application-hero h1 {
        font-size: clamp(27px, 3vw, 35px);
        line-height: 1.25;
        font-weight: 800;
        margin: 13px 0;
    }

    .application-hero h1 span {
        color: #C7CEFF;
    }

    .application-hero p {
        max-width: 540px;
        color: #E4E7FF;
        font-size: 13px;
        line-height: 1.8;
        margin: 0;
    }

    .application-hero-decoration {
        position: absolute;
        right: 55px;
        top: 0;
        bottom: 0;
        width: 240px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(255,255,255,.20);
    }

    .application-hero-decoration > i {
        position: relative;
        z-index: 1;
        font-size: 105px;
        transform: rotate(-12deg);
    }

    .application-hero-circle {
        position: absolute;
        width: 205px;
        height: 205px;
        border: 1px solid rgba(255,255,255,.20);
        border-radius: 50%;
        background: rgba(255,255,255,.06);
        box-shadow: 0 0 0 22px rgba(255,255,255,.025);
    }

    /* SUMMARY */
    .application-summary {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        gap: 18px;
        padding: 23px 25px;
        border: 1px solid #E7E8F2;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 5px 18px rgba(32,36,91,.035);
    }

    .summary-icon {
        width: 55px;
        height: 55px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        color: #4658B2;
        background: linear-gradient(135deg, #F0F0FB, #E6E9FC);
        font-size: 24px;
    }

    .summary-content {
        position: relative;
        z-index: 1;
    }

    .summary-content span {
        color: #8589A0;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.3px;
    }

    .summary-content h2 {
        color: #25294A;
        font-size: 28px;
        font-weight: 800;
        margin: 3px 0;
    }

    .summary-content p {
        color: #8589A0;
        font-size: 11px;
        margin: 0;
    }

    .summary-decoration {
        position: absolute;
        right: 28px;
        color: rgba(100,118,217,.08);
        font-size: 75px;
        transform: rotate(-12deg);
    }

    /* LIST HEADING */
    .application-list-heading {
        display: flex;
        justify-content: space-between;
        align-items: end;
        gap: 15px;
    }

    .section-eyebrow {
        color: #6476D9;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.5px;
    }

    .application-list-heading h2 {
        color: #25294A;
        font-size: 21px;
        font-weight: 800;
        margin: 5px 0;
    }

    .application-list-heading p {
        color: #8589A0;
        font-size: 11px;
        margin: 0;
    }

    .find-job-link {
        padding: 10px 13px;
        border: 1px solid #DDE0F4;
        border-radius: 9px;
        color: #4658B2;
        background: #F7F7FC;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s ease;
    }

    .find-job-link:hover {
        color: #fff;
        border-color: transparent;
        background: linear-gradient(115deg, #3547A5, #6476D9);
    }

    /* APPLICATION CARD */
    .application-card {
        overflow: hidden;
        border: 1px solid #E7E8F2;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 4px 16px rgba(32,36,91,.035);
        transition: .2s ease;
    }

    .application-card:hover {
        border-color: #D2D7F5;
        box-shadow: 0 9px 24px rgba(53,71,165,.08);
    }

    .application-card-main {
        display: flex;
        align-items: center;
        gap: 17px;
        padding: 23px;
    }

    .application-company-icon {
        width: 54px;
        height: 54px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        color: #4658B2;
        background: linear-gradient(135deg, #F0F0FB, #E6E9FC);
        font-size: 23px;
    }

    .application-information {
        flex: 1;
        min-width: 0;
    }

    .application-number {
        color: #8A79C7;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .application-information h3 {
        color: #25294A;
        font-size: 16px;
        font-weight: 750;
        margin: 6px 0 4px;
    }

    .application-company {
        color: #777D99;
        font-size: 12px;
        margin-bottom: 12px;
    }

    .application-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px 17px;
        color: #8589A0;
        font-size: 10px;
    }

    .application-meta i {
        color: #6476D9;
        margin-right: 4px;
    }

    /* STATUS */
    .application-status {
        min-width: 150px;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 7px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 12px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .status-pending {
        color: #B87521;
        background: #FFF4E4;
        border: 1px solid #F8E4C7;
    }

    .status-reviewed {
        color: #3C65B8;
        background: #EAF0FF;
        border: 1px solid #DCE5FF;
    }

    .status-accepted {
        color: #23845A;
        background: #E7F6EE;
        border: 1px solid #D2EEDF;
    }

    .status-rejected {
        color: #C04B57;
        background: #FFF0F0;
        border: 1px solid #F8DDDF;
    }

    .status-other {
        color: #666B83;
        background: #F0F1F6;
    }

    .application-status small {
        color: #9296AA;
        font-size: 9px;
        text-align: right;
    }

    /* NOTIFIKASI LAMARAN DITERIMA */
    .accepted-notification {
        margin: 0 23px 17px;
        padding: 19px 21px;
        border: 1px solid #CDEBD9;
        border-radius: 13px;
        background: linear-gradient(120deg, #F0FAF4, #E8F6EE);
    }

    .accepted-notification-heading {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #19764D;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .accepted-notification-heading i {
        font-size: 19px;
    }

    .accepted-notification p {
        color: #466956;
        font-size: 12px;
        line-height: 1.8;
        margin-bottom: 12px;
    }

    .accepted-contact-info {
        color: #527461;
        font-size: 11px;
        margin-bottom: 8px;
    }

    .accepted-whatsapp {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 8px;
        color: #19764D;
        background: #DDF2E5;
        font-size: 11px;
    }

    /* CARD FOOTER */
    .application-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 13px 23px;
        border-top: 1px solid #EFF0F7;
        background: #FCFCFE;
    }

    .application-card-footer > span {
        color: #9296AA;
        font-size: 10px;
    }

    .application-card-footer > span i {
        color: #6476D9;
    }

    .application-detail-link {
        color: #4658B2;
        font-size: 10px;
        font-weight: 750;
        text-decoration: none;
    }

    .application-detail-link:hover {
        color: #20245B;
    }

    /* TOMBOL HAPUS LAMARAN */
    .application-card-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 15px;
    }

    .application-card-actions form {
        margin: 0;
    }

    .application-delete-button {
        padding: 7px 11px;
        border: 1px solid #F2D5D8;
        border-radius: 8px;
        color: #C04B57;
        background: #FFF5F5;
        font-size: 10px;
        font-weight: 750;
        transition: .2s ease;
    }

    .application-delete-button:hover {
        color: #fff;
        border-color: #C04B57;
        background: #C04B57;
    }

    /* EMPTY STATE */
    .application-empty {
        padding: 55px 20px;
        text-align: center;
        border: 1px dashed #D6D9EF;
        border-radius: 17px;
        background: #fff;
    }

    .empty-icon {
        width: 68px;
        height: 68px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 17px;
        border-radius: 20px;
        color: #6476D9;
        background: #F0F0FB;
        font-size: 29px;
    }

    .application-empty h3 {
        color: #25294A;
        font-size: 18px;
        font-weight: 800;
    }

    .application-empty p {
        max-width: 440px;
        margin: 0 auto 20px;
        color: #8589A0;
        font-size: 12px;
        line-height: 1.8;
    }

    .empty-action {
        display: inline-block;
        padding: 11px 17px;
        border-radius: 9px;
        color: #fff;
        background: linear-gradient(115deg, #3547A5, #6476D9);
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s ease;
    }

    .empty-action:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 5px 14px rgba(53,71,165,.2);
    }

    /* PAGINATION */
    .application-pagination nav {
        display: flex;
        justify-content: center;
    }

    .application-pagination .pagination {
        gap: 5px;
    }

    .application-pagination .page-link {
        border: 1px solid #E3E5F2;
        border-radius: 8px !important;
        color: #4658B2;
        font-size: 12px;
        box-shadow: none;
    }

    .application-pagination .page-item.active .page-link {
        border-color: transparent;
        color: #fff;
        background: linear-gradient(115deg, #3547A5, #6476D9);
    }

    /* RESPONSIVE */
    @media (max-width: 767px) {
        .application-hero {
            min-height: auto;
            padding: 30px 23px;
            border-radius: 18px;
        }

        .application-hero-decoration {
            opacity: .22;
            right: -90px;
        }

        .application-hero h1 {
            font-size: 27px;
        }

        .application-list-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .application-card-main {
            align-items: flex-start;
            flex-wrap: wrap;
            padding: 19px;
        }

        .application-information {
            width: calc(100% - 75px);
            flex: auto;
        }

        .application-status {
            width: 100%;
            align-items: flex-start;
            padding-left: 71px;
        }

        .application-status small {
            text-align: left;
        }

        .application-card-footer {
            align-items: flex-start;
            flex-direction: column;
            padding: 12px 18px;
        }

        .application-card-actions {
            width: 100%;
            justify-content: flex-start;
            gap: 12px;
        }

        .application-meta {
            flex-direction: column;
            align-items: flex-start;
            gap: 7px;
        }

        .accepted-notification {
            margin-left: 12px;
            margin-right: 12px;
            padding: 15px;
        }

        .accepted-notification p {
            font-size: 11px;
        }
    }
</style>
@endpush
