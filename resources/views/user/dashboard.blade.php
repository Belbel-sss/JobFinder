@extends('layouts.user')

@section('title', 'Dashboard - JobFinder')

@section('content')
<div class="container py-4 user-dashboard">

    {{-- HERO SECTION --}}
    <section class="career-hero mb-5">
        <div class="hero-pattern hero-pattern-one"></div>
        <div class="hero-pattern hero-pattern-two"></div>

        <div class="row align-items-center position-relative">
            <div class="col-lg-7 hero-main">
                <div class="hero-tag">
                    <i class="bi bi-stars me-2"></i>
                    WELCOME TO JOBFINDER
                </div>

                <h1>
                    Halo, {{ auth()->user()->name }}!
                    <br>
                    <span>Temukan Karier Impianmu.</span>
                </h1>

                <p class="hero-description">
                    Setiap perjalanan hebat dimulai dari sebuah kesempatan.
                    Temukan lowongan pekerjaan yang sesuai dengan minat,
                    kemampuan, dan tujuan kariermu.
                </p>

                <form action="{{ route('user.jobs.index') }}"
                      method="GET"
                      class="hero-search">

                    <div class="search-input">
                        <i class="bi bi-search"></i>
                        <input type="text"
                               name="search"
                               placeholder="Cari posisi atau perusahaan..."
                               value="{{ request('search') }}">
                    </div>

                    <button type="submit">
                        Cari Pekerjaan
                        <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                </form>

                <div class="hero-note">
                    <i class="bi bi-check-circle-fill"></i>
                    Temukan peluang baru dan mulai langkah kariermu.
                </div>
            </div>

            <div class="col-lg-5 hero-visual d-none d-lg-block">
                <div class="visual-circle"></div>

                <div class="floating-card floating-card-top">
                    <div class="floating-icon">
                        <i class="bi bi-briefcase-fill"></i>
                    </div>
                    <div>
                        <strong>Peluang Baru</strong>
                        <small>Kesempatan menantimu</small>
                    </div>
                </div>

                <div class="career-illustration">
                    <i class="bi bi-person-workspace"></i>
                    <div class="illustration-spark spark-one">
                        <i class="bi bi-stars"></i>
                    </div>
                    <div class="illustration-spark spark-two">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </div>
                </div>

                <div class="floating-card floating-card-bottom">
                    <div class="floating-icon secondary-icon">
                        <i class="bi bi-file-earmark-check-fill"></i>
                    </div>
                    <div>
                        <strong>Langkah Kariermu</strong>
                        <small>Dimulai dari sini</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- INTRO SECTION --}}
    <section class="jobs-intro mb-4">
        <div>
            <span class="section-eyebrow">CAREER OPPORTUNITIES</span>
            <h2>Temukan Peluang Terbaik</h2>
            <p>Jelajahi lowongan pekerjaan terbaru yang tersedia untukmu.</p>
        </div>

        <a href="{{ route('user.jobs.index') }}" class="see-all-link">
            Lihat Semua Lowongan
            <i class="bi bi-arrow-up-right ms-1"></i>
        </a>
    </section>

    {{-- LATEST JOBS --}}
    <section class="row g-4">
        @forelse($latestJobs as $job)
            <div class="col-12 col-md-6 col-xl-4">
                <article class="job-opportunity-card h-100">

                    <div class="job-card-header">
                        <div class="company-logo-placeholder">
                            <i class="bi bi-building"></i>
                        </div>

                        <span class="employment-badge">
                            {{ $job->employment_type }}
                        </span>
                    </div>

                    <div class="job-card-content">
                        <span class="job-category">
                            {{ $job->category->name ?? 'Umum' }}
                        </span>

                        <h3>{{ $job->title }}</h3>

                        <p class="job-company">
                            {{ $job->company->name ?? 'Perusahaan' }}
                        </p>

                        <div class="job-meta">
                            <span>
                                <i class="bi bi-geo-alt"></i>
                                {{ $job->location }}
                            </span>
                        </div>

                        <div class="job-card-divider"></div>

                        <div class="job-card-footer">
                            <div>
                                <small>Informasi Gaji</small>

                                @if($job->salary_min || $job->salary_max)
                                    <strong>
                                        Rp{{ $job->salary_min ? number_format($job->salary_min, 0, ',', '.') : '...' }}
                                        -
                                        Rp{{ $job->salary_max ? number_format($job->salary_max, 0, ',', '.') : '...' }}
                                    </strong>
                                @else
                                    <strong class="salary-muted">Tidak dicantumkan</strong>
                                @endif
                            </div>

                            <a href="{{ route('user.jobs.show', $job->id) }}"
                               class="job-arrow-button"
                               aria-label="Lihat detail lowongan">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        </div>
                    </div>

                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="empty-jobs">
                    <div class="empty-jobs-icon">
                        <i class="bi bi-briefcase"></i>
                    </div>
                    <h3>Belum Ada Lowongan Terbaru</h3>
                    <p>
                        Saat ini belum ada lowongan yang tersedia.
                        Silakan kunjungi kembali halaman ini nanti.
                    </p>
                    <a href="{{ route('user.jobs.index') }}">
                        Kunjungi Halaman Lowongan
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        @endforelse
    </section>

    {{-- CAREER CALL TO ACTION --}}
    <section class="career-cta mt-5">
        <div class="cta-icon">
            <i class="bi bi-send-fill"></i>
        </div>

        <div class="cta-content">
            <span>YOUR NEXT STEP</span>
            <h3>Sudah Mengirim Lamaran?</h3>
            <p>
                Pantau perkembangan lamaran pekerjaanmu dan lihat
                informasi status terbaru melalui halaman Lamaran Saya.
            </p>
        </div>

        <a href="{{ route('user.applications.index') }}" class="cta-button">
            Lihat Lamaran Saya
            <i class="bi bi-arrow-right ms-2"></i>
        </a>
    </section>

</div>
@endsection

@push('styles')
<style>
    .user-dashboard {
        padding-bottom: 30px;
    }

    /* HERO */
    .career-hero {
        position: relative;
        overflow: hidden;
        min-height: 390px;
        padding: 52px 48px;
        border-radius: 25px;
        color: #fff;
        background: linear-gradient(
            115deg,
            #20245B 0%,
            #3547A5 55%,
            #6476D9 100%
        );
        box-shadow: 0 18px 45px rgba(53, 71, 165, .20);
    }

    .hero-main {
        z-index: 2;
    }

    .hero-tag {
        display: inline-flex;
        align-items: center;
        padding: 8px 13px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 30px;
        background: rgba(255,255,255,.10);
        color: #E6E8FF;
        font-size: 10px;
        font-weight: 750;
        letter-spacing: 1.5px;
        margin-bottom: 22px;
    }

    .hero-main h1 {
        font-size: clamp(30px, 3.4vw, 43px);
        line-height: 1.2;
        font-weight: 800;
        letter-spacing: -1.2px;
        margin-bottom: 17px;
    }

    .hero-main h1 span {
        color: #C7CEFF;
    }

    .hero-description {
        max-width: 570px;
        color: #E2E5FF;
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 25px;
    }

    .hero-search {
        display: flex;
        align-items: center;
        gap: 8px;
        max-width: 580px;
        padding: 7px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(17, 22, 69, .18);
    }

    .search-input {
        flex: 1;
        display: flex;
        align-items: center;
        gap: 10px;
        padding-left: 12px;
        min-width: 0;
    }

    .search-input i {
        color: #6476D9;
        font-size: 17px;
    }

    .search-input input {
        width: 100%;
        min-width: 0;
        border: none;
        outline: none;
        color: #25294A;
        font-size: 13px;
        padding: 10px 0;
        background: transparent;
    }

    .search-input input::placeholder {
        color: #A0A3B6;
    }

    .hero-search button {
        flex-shrink: 0;
        border: none;
        border-radius: 9px;
        padding: 12px 17px;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        background: linear-gradient(115deg, #3547A5, #6476D9);
        transition: .2s ease;
    }

    .hero-search button:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 13px rgba(53,71,165,.25);
    }

    .hero-note {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #DCE0FF;
        font-size: 11px;
        margin-top: 17px;
    }

    .hero-note i {
        color: #B9F0D1;
    }

    /* HERO DECORATION */
    .hero-pattern {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
        background: rgba(255,255,255,.055);
    }

    .hero-pattern-one {
        width: 430px;
        height: 430px;
        right: -100px;
        top: -220px;
    }

    .hero-pattern-two {
        width: 320px;
        height: 320px;
        right: 190px;
        bottom: -250px;
    }

    .hero-visual {
        position: relative;
        height: 285px;
    }

    .visual-circle {
        position: absolute;
        width: 250px;
        height: 250px;
        top: 15px;
        left: 50%;
        transform: translateX(-50%);
        border: 1px solid rgba(255,255,255,.20);
        border-radius: 50%;
        background: rgba(255,255,255,.08);
        box-shadow: 0 0 0 25px rgba(255,255,255,.035),
                    0 0 0 50px rgba(255,255,255,.025);
    }

    .career-illustration {
        position: absolute;
        z-index: 1;
        top: 35px;
        left: 50%;
        transform: translateX(-50%);
        width: 200px;
        height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: #E7E9FF;
        background: linear-gradient(
            145deg,
            rgba(255,255,255,.22),
            rgba(255,255,255,.06)
        );
        border: 1px solid rgba(255,255,255,.22);
    }

    .career-illustration > i {
        font-size: 105px;
        filter: drop-shadow(0 10px 15px rgba(20,25,80,.15));
    }

    .illustration-spark {
        position: absolute;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 37px;
        height: 37px;
        border-radius: 12px;
        background: #fff;
        color: #6476D9;
        box-shadow: 0 7px 18px rgba(20,25,80,.15);
    }

    .spark-one {
        top: 5px;
        right: 10px;
    }

    .spark-two {
        bottom: 10px;
        left: 0;
        color: #D9A54D;
    }

    .floating-card {
        position: absolute;
        z-index: 3;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px 14px;
        border: 1px solid rgba(255,255,255,.6);
        border-radius: 13px;
        background: rgba(255,255,255,.96);
        color: #25294A;
        box-shadow: 0 10px 25px rgba(20,25,80,.15);
    }

    .floating-card-top {
        top: 8px;
        right: -5px;
    }

    .floating-card-bottom {
        bottom: 0;
        left: -5px;
    }

    .floating-icon {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        color: #4658B2;
        background: #ECEEFC;
        font-size: 17px;
    }

    .secondary-icon {
        color: #8060C7;
        background: #F0EAFE;
    }

    .floating-card strong,
    .floating-card small {
        display: block;
    }

    .floating-card strong {
        font-size: 11px;
        margin-bottom: 3px;
    }

    .floating-card small {
        color: #8589A0;
        font-size: 9px;
    }

    /* SECTION INTRO */
    .jobs-intro {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 20px;
    }

    .section-eyebrow {
        color: #6476D9;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.6px;
    }

    .jobs-intro h2 {
        color: #25294A;
        font-size: 24px;
        font-weight: 800;
        margin: 7px 0 5px;
    }

    .jobs-intro p {
        color: #8589A0;
        font-size: 13px;
        margin: 0;
    }

    .see-all-link {
        color: #4658B2;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        padding-bottom: 4px;
    }

    .see-all-link:hover {
        color: #20245B;
    }

    /* JOB CARDS */
    .job-opportunity-card {
        overflow: hidden;
        background: #fff;
        border: 1px solid #E7E8F2;
        border-radius: 17px;
        box-shadow: 0 5px 18px rgba(32,36,91,.035);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .job-opportunity-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 30px rgba(53,71,165,.11);
        border-color: #D4D8F5;
    }

    .job-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 20px 0;
    }

    .company-logo-placeholder {
        width: 47px;
        height: 47px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        color: #4658B2;
        background: linear-gradient(135deg, #F0F0FB, #E6E9FC);
        font-size: 21px;
    }

    .employment-badge {
        color: #4658B2;
        background: #F0F0FB;
        border: 1px solid #E5E7FA;
        border-radius: 30px;
        padding: 6px 10px;
        font-size: 10px;
        font-weight: 700;
    }

    .job-card-content {
        padding: 17px 20px 20px;
    }

    .job-category {
        color: #8A79C7;
        font-size: 10px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .8px;
    }

    .job-card-content h3 {
        color: #25294A;
        font-size: 17px;
        font-weight: 750;
        margin: 7px 0 5px;
    }

    .job-company {
        color: #777D99;
        font-size: 12px;
        margin-bottom: 17px;
    }

    .job-meta {
        color: #8589A0;
        font-size: 12px;
    }

    .job-meta i {
        color: #6476D9;
        margin-right: 5px;
    }

    .job-card-divider {
        height: 1px;
        background: #EFF0F7;
        margin: 18px 0 15px;
    }

    .job-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .job-card-footer small,
    .job-card-footer strong {
        display: block;
    }

    .job-card-footer small {
        color: #9296AA;
        font-size: 10px;
        margin-bottom: 5px;
    }

    .job-card-footer strong {
        color: #3547A5;
        font-size: 12px;
        font-weight: 750;
    }

    .job-card-footer .salary-muted {
        color: #8589A0;
        font-weight: 500;
    }

    .job-arrow-button {
        width: 39px;
        height: 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 11px;
        color: #fff;
        background: linear-gradient(115deg, #3547A5, #6476D9);
        text-decoration: none;
        font-size: 17px;
        transition: .2s ease;
    }

    .job-arrow-button:hover {
        color: #fff;
        transform: rotate(45deg);
        box-shadow: 0 5px 13px rgba(53,71,165,.2);
    }

    /* EMPTY STATE */
    .empty-jobs {
        padding: 55px 20px;
        text-align: center;
        border: 1px dashed #D6D9EF;
        border-radius: 18px;
        background: #fff;
    }

    .empty-jobs-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 17px;
        border-radius: 20px;
        background: #F0F0FB;
        color: #6476D9;
        font-size: 28px;
    }

    .empty-jobs h3 {
        color: #25294A;
        font-size: 17px;
        font-weight: 750;
    }

    .empty-jobs p {
        color: #8589A0;
        font-size: 13px;
        margin-bottom: 18px;
    }

    .empty-jobs a {
        display: inline-block;
        color: #4658B2;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    /* CTA */
    .career-cta {
        display: flex;
        align-items: center;
        gap: 18px;
        padding: 25px 28px;
        border: 1px solid #E0E2F5;
        border-radius: 17px;
        background: linear-gradient(
            120deg,
            #F4F3FA 0%,
            #ECEBFA 55%,
            #E3E5FA 100%
        );
    }

    .cta-icon {
        width: 53px;
        height: 53px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #4658B2;
        background: #fff;
        border-radius: 15px;
        font-size: 22px;
        box-shadow: 0 4px 12px rgba(53,71,165,.07);
    }

    .cta-content {
        flex: 1;
    }

    .cta-content span {
        color: #6476D9;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.4px;
    }

    .cta-content h3 {
        color: #25294A;
        font-size: 16px;
        font-weight: 750;
        margin: 5px 0;
    }

    .cta-content p {
        color: #777D99;
        font-size: 12px;
        margin: 0;
        line-height: 1.6;
    }

    .cta-button {
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        padding: 12px 17px;
        border-radius: 10px;
        color: #fff;
        background: linear-gradient(115deg, #3547A5, #6476D9);
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        transition: .2s ease;
    }

    .cta-button:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(53,71,165,.2);
    }

    /* RESPONSIVE */
    @media (max-width: 991px) {
        .career-hero {
            padding: 38px 30px;
        }

        .hero-description {
            max-width: 100%;
        }
    }

    @media (max-width: 767px) {
        .career-hero {
            padding: 32px 22px;
            border-radius: 19px;
        }

        .hero-main h1 {
            font-size: 29px;
        }

        .hero-search {
            align-items: stretch;
            flex-direction: column;
            padding: 9px;
        }

        .search-input {
            padding: 0 8px;
        }

        .hero-search button {
            width: 100%;
        }

        .jobs-intro {
            align-items: flex-start;
            flex-direction: column;
            gap: 12px;
        }

        .jobs-intro h2 {
            font-size: 21px;
        }

        .career-cta {
            align-items: flex-start;
            flex-wrap: wrap;
            padding: 20px;
        }

        .cta-content {
            min-width: calc(100% - 75px);
        }

        .cta-button {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush
