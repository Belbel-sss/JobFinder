@extends('layouts.user')

@section('title', 'Cari Lowongan - JobFinder')

@section('content')
<div class="container py-4 job-page">

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- HEADER --}}
    <section class="jobs-hero mb-4">
        <div class="jobs-hero-content">
            <span class="jobs-hero-label">
                <i class="bi bi-stars me-2"></i>
                CAREER OPPORTUNITIES
            </span>

            <h1>Temukan Pekerjaan <span>Impianmu.</span></h1>

            <p>
                Jelajahi berbagai peluang karier dan temukan pekerjaan
                yang sesuai dengan kemampuan serta tujuanmu.
            </p>

            <div class="jobs-hero-note">
                <i class="bi bi-check-circle-fill"></i>
                Mulai perjalanan kariermu bersama JobFinder.
            </div>
        </div>

        <div class="jobs-hero-decoration">
            <div class="jobs-hero-circle"></div>
            <i class="bi bi-briefcase-fill"></i>
            <span class="hero-spark spark-a"><i class="bi bi-stars"></i></span>
            <span class="hero-spark spark-b"><i class="bi bi-lightning-charge-fill"></i></span>
        </div>
    </section>

    {{-- FORM PENCARIAN --}}
    <section class="search-panel mb-4">
        <div class="search-panel-heading">
            <div class="search-panel-icon">
                <i class="bi bi-search"></i>
            </div>
            <div>
                <h2>Cari Lowongan</h2>
                <p>Gunakan kata kunci dan filter untuk menemukan pekerjaan.</p>
            </div>
        </div>

        <form action="{{ route('user.jobs.index') }}" method="GET">
            <div class="row g-3 align-items-end">

                <div class="col-12 col-md-4">
                    <label class="form-label">Kata Kunci</label>
                    <div class="filter-input">
                        <i class="bi bi-search"></i>
                        <input
                            type="text"
                            name="search"
                            placeholder="Nama pekerjaan atau perusahaan"
                            value="{{ request('search') }}"
                        >
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label">Kategori</label>
                    <div class="filter-select">
                        <i class="bi bi-grid"></i>
                        <select name="category">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ request('category') == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label">Jenis Pekerjaan</label>
                    <div class="filter-select">
                        <i class="bi bi-briefcase"></i>
                        <select name="employment_type">
                            <option value="">Semua Jenis</option>
                            @foreach ($employmentTypes as $type)
                                <option
                                    value="{{ $type }}"
                                    {{ request('employment_type') == $type ? 'selected' : '' }}
                                >
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-12 col-md-2">
                    <button type="submit" class="search-submit w-100">
                        <i class="bi bi-search me-1"></i>
                        Cari
                    </button>
                </div>

            </div>

            @if(request()->hasAny(['search', 'category', 'employment_type']))
                <div class="reset-filter">
                    <a href="{{ route('user.jobs.index') }}">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Hapus semua filter
                    </a>
                </div>
            @endif
        </form>
    </section>

    {{-- JUDUL HASIL --}}
    <section class="results-heading mb-3">
        <div>
            <span class="results-eyebrow">JOB LISTINGS</span>
            <h2>Daftar Lowongan</h2>
            <p>Temukan kesempatan berikutnya untuk kariermu.</p>
        </div>

        <div class="results-count">
            <strong>{{ $jobs->total() }}</strong>
            <span>Lowongan ditemukan</span>
        </div>
    </section>

    {{-- DAFTAR LOWONGAN --}}
    @if ($jobs->count() > 0)

        <div class="row g-4">
            @foreach ($jobs as $job)
                <div class="col-12 col-md-6 col-xl-4">
                    <article class="job-listing-card h-100">

                        <div class="job-listing-top">
                            <div class="listing-company-icon">
                                <i class="bi bi-building"></i>
                            </div>

                            <span class="listing-type">
                                {{ $job->employment_type }}
                            </span>
                        </div>

                        <div class="listing-content">
                            <span class="listing-category">
                                {{ $job->category->name ?? 'Umum' }}
                            </span>

                            <h3>{{ $job->title }}</h3>

                            <p class="listing-company-name">
                                {{ $job->company->name ?? 'Perusahaan' }}
                            </p>

                            <div class="listing-info">
                                <span>
                                    <i class="bi bi-geo-alt"></i>
                                    {{ $job->location }}
                                </span>
                            </div>

                            <div class="listing-salary">
                                <small>Informasi Gaji</small>

                                @if ($job->salary_min && $job->salary_max)
                                    <strong>
                                        Rp{{ number_format($job->salary_min, 0, ',', '.') }}
                                        - Rp{{ number_format($job->salary_max, 0, ',', '.') }}
                                    </strong>
                                @elseif ($job->salary_min)
                                    <strong>
                                        Mulai Rp{{ number_format($job->salary_min, 0, ',', '.') }}
                                    </strong>
                                @elseif ($job->salary_max)
                                    <strong>
                                        Hingga Rp{{ number_format($job->salary_max, 0, ',', '.') }}
                                    </strong>
                                @else
                                    <strong class="salary-not-listed">
                                        Tidak dicantumkan
                                    </strong>
                                @endif
                            </div>

                            <div class="listing-footer">
                                <small>
                                    <i class="bi bi-calendar3 me-1"></i>
                                    @if ($job->deadline)
                                        Batas: {{ $job->deadline->format('d M Y') }}
                                    @else
                                        Tanpa batas tanggal
                                    @endif
                                </small>

                                <a href="{{ route('user.jobs.show', $job->id) }}"
                                   class="listing-detail-button">
                                    Detail
                                    <i class="bi bi-arrow-up-right ms-1"></i>
                                </a>
                            </div>
                        </div>

                    </article>
                </div>
            @endforeach
        </div>

        {{-- PAGINATION --}}
        <div class="job-pagination mt-4">
            {{ $jobs->links() }}
        </div>

    @else

        {{-- EMPTY STATE --}}
        <div class="empty-listings">
            <div class="empty-listings-icon">
                <i class="bi bi-search"></i>
            </div>

            <h3>Lowongan Tidak Ditemukan</h3>

            <p>
                Belum ada lowongan yang sesuai dengan pencarianmu.
                Coba gunakan kata kunci atau filter yang berbeda.
            </p>

            <a href="{{ route('user.jobs.index') }}" class="empty-reset-button">
                <i class="bi bi-arrow-counterclockwise me-1"></i>
                Reset Pencarian
            </a>
        </div>

    @endif

</div>
@endsection

@push('styles')
<style>
    .job-page {
        padding-bottom: 35px;
    }

    /* HERO */
    .jobs-hero {
        position: relative;
        overflow: hidden;
        min-height: 235px;
        padding: 39px 42px;
        border-radius: 22px;
        color: #fff;
        background: linear-gradient(115deg, #20245B 0%, #3547A5 55%, #6476D9 100%);
        box-shadow: 0 14px 35px rgba(53,71,165,.16);
    }

    .jobs-hero-content {
        position: relative;
        z-index: 2;
        max-width: 650px;
    }

    .jobs-hero-label {
        display: inline-block;
        color: #DDE2FF;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        margin-bottom: 13px;
    }

    .jobs-hero h1 {
        font-size: clamp(27px, 3vw, 36px);
        font-weight: 800;
        letter-spacing: -.8px;
        margin-bottom: 12px;
    }

    .jobs-hero h1 span {
        color: #C7CEFF;
    }

    .jobs-hero-content p {
        color: #E4E7FF;
        font-size: 13px;
        line-height: 1.8;
        max-width: 550px;
        margin-bottom: 16px;
    }

    .jobs-hero-note {
        color: #E0E5FF;
        font-size: 11px;
    }

    .jobs-hero-note i {
        color: #B9F0D1;
        margin-right: 6px;
    }

    .jobs-hero-decoration {
        position: absolute;
        width: 300px;
        height: 250px;
        right: 35px;
        top: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(255,255,255,.17);
    }

    .jobs-hero-decoration > i {
        position: relative;
        z-index: 1;
        font-size: 115px;
        transform: rotate(-10deg);
    }

    .jobs-hero-circle {
        position: absolute;
        width: 220px;
        height: 220px;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 50%;
        background: rgba(255,255,255,.06);
        box-shadow: 0 0 0 22px rgba(255,255,255,.025);
    }

    .hero-spark {
        position: absolute;
        z-index: 2;
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        color: #6476D9;
        background: #fff;
        font-size: 15px;
    }

    .spark-a {
        top: 30px;
        right: 55px;
    }

    .spark-b {
        bottom: 32px;
        left: 35px;
        color: #D39B43;
    }

    /* SEARCH PANEL */
    .search-panel {
        padding: 25px;
        border: 1px solid #E7E8F2;
        border-radius: 17px;
        background: #fff;
        box-shadow: 0 5px 20px rgba(32,36,91,.04);
    }

    .search-panel-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 21px;
    }

    .search-panel-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #4658B2;
        background: #ECEEFC;
        border-radius: 12px;
        font-size: 19px;
    }

    .search-panel-heading h2 {
        color: #25294A;
        font-size: 17px;
        font-weight: 750;
        margin: 0 0 4px;
    }

    .search-panel-heading p {
        color: #8589A0;
        font-size: 11px;
        margin: 0;
    }

    .search-panel .form-label {
        color: #444967;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .filter-input,
    .filter-select {
        display: flex;
        align-items: center;
        gap: 9px;
        height: 44px;
        padding: 0 12px;
        border: 1px solid #E4E6F0;
        border-radius: 9px;
        background: #FAFAFD;
        transition: .2s ease;
    }

    .filter-input:focus-within,
    .filter-select:focus-within {
        border-color: #8793E1;
        box-shadow: 0 0 0 3px rgba(100,118,217,.10);
        background: #fff;
    }

    .filter-input i,
    .filter-select i {
        color: #7C86C9;
        font-size: 14px;
        flex-shrink: 0;
    }

    .filter-input input,
    .filter-select select {
        width: 100%;
        min-width: 0;
        height: 100%;
        border: none;
        outline: none;
        color: #444967;
        background: transparent;
        font-size: 11px;
    }

    .filter-input input::placeholder {
        color: #A0A3B6;
    }

    .filter-select select {
        cursor: pointer;
    }

    .search-submit {
        height: 44px;
        border: none;
        border-radius: 9px;
        color: #fff;
        background: linear-gradient(115deg, #3547A5, #6476D9);
        font-size: 12px;
        font-weight: 700;
        transition: .2s ease;
    }

    .search-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(53,71,165,.20);
    }

    .reset-filter {
        margin-top: 13px;
        text-align: right;
    }

    .reset-filter a {
        color: #6476D9;
        font-size: 11px;
        font-weight: 650;
        text-decoration: none;
    }

    /* RESULTS */
    .results-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .results-eyebrow {
        color: #6476D9;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.5px;
    }

    .results-heading h2 {
        color: #25294A;
        font-size: 21px;
        font-weight: 800;
        margin: 5px 0;
    }

    .results-heading p {
        color: #8589A0;
        font-size: 11px;
        margin: 0;
    }

    .results-count {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 10px 14px;
        border: 1px solid #E3E5F5;
        border-radius: 10px;
        background: #F4F3FA;
    }

    .results-count strong {
        color: #3547A5;
        font-size: 19px;
    }

    .results-count span {
        color: #737895;
        font-size: 10px;
    }

    /* JOB CARDS */
    .job-listing-card {
        overflow: hidden;
        border: 1px solid #E7E8F2;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 4px 16px rgba(32,36,91,.035);
        transition: .25s ease;
    }

    .job-listing-card:hover {
        transform: translateY(-5px);
        border-color: #D2D7F5;
        box-shadow: 0 13px 28px rgba(53,71,165,.10);
    }

    .job-listing-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 19px 19px 0;
    }

    .listing-company-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #4658B2;
        background: linear-gradient(135deg, #F0F0FB, #E6E9FC);
        border-radius: 12px;
        font-size: 20px;
    }

    .listing-type {
        padding: 6px 10px;
        border-radius: 20px;
        color: #4658B2;
        background: #F0F0FB;
        border: 1px solid #E5E7FA;
        font-size: 10px;
        font-weight: 700;
    }

    .listing-content {
        padding: 17px 19px 19px;
    }

    .listing-category {
        color: #8A79C7;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .8px;
        text-transform: uppercase;
    }

    .listing-content h3 {
        color: #25294A;
        font-size: 17px;
        font-weight: 750;
        margin: 7px 0 5px;
    }

    .listing-company-name {
        color: #777D99;
        font-size: 12px;
        margin-bottom: 15px;
    }

    .listing-info {
        color: #8589A0;
        font-size: 11px;
    }

    .listing-info i {
        color: #6476D9;
        margin-right: 5px;
    }

    .listing-salary {
        margin-top: 18px;
    }

    .listing-salary small,
    .listing-salary strong {
        display: block;
    }

    .listing-salary small {
        color: #9296AA;
        font-size: 10px;
        margin-bottom: 5px;
    }

    .listing-salary strong {
        color: #3547A5;
        font-size: 12px;
        font-weight: 750;
    }

    .listing-salary .salary-not-listed {
        color: #8589A0;
        font-weight: 500;
    }

    .listing-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        border-top: 1px solid #EFF0F7;
        margin-top: 17px;
        padding-top: 15px;
    }

    .listing-footer small {
        color: #9296AA;
        font-size: 10px;
    }

    .listing-detail-button {
        display: inline-flex;
        align-items: center;
        padding: 9px 12px;
        border-radius: 8px;
        color: #fff;
        background: linear-gradient(115deg, #3547A5, #6476D9);
        font-size: 10px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s ease;
    }

    .listing-detail-button:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(53,71,165,.2);
    }

    /* EMPTY STATE */
    .empty-listings {
        padding: 55px 20px;
        text-align: center;
        border: 1px dashed #D6D9EF;
        border-radius: 17px;
        background: #fff;
    }

    .empty-listings-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 17px;
        border-radius: 20px;
        color: #6476D9;
        background: #F0F0FB;
        font-size: 27px;
    }

    .empty-listings h3 {
        color: #25294A;
        font-size: 17px;
        font-weight: 750;
    }

    .empty-listings p {
        max-width: 430px;
        margin: 0 auto 18px;
        color: #8589A0;
        font-size: 12px;
        line-height: 1.7;
    }

    .empty-reset-button {
        display: inline-block;
        padding: 10px 15px;
        border-radius: 9px;
        color: #fff;
        background: linear-gradient(115deg, #3547A5, #6476D9);
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
    }

    .empty-reset-button:hover {
        color: #fff;
        opacity: .9;
    }

    /* PAGINATION */
    .job-pagination nav {
        display: flex;
        justify-content: center;
    }

    .job-pagination .pagination {
        gap: 5px;
    }

    .job-pagination .page-link {
        border: 1px solid #E3E5F2;
        border-radius: 8px !important;
        color: #4658B2;
        font-size: 12px;
        box-shadow: none;
    }

    .job-pagination .page-item.active .page-link {
        border-color: transparent;
        color: #fff;
        background: linear-gradient(115deg, #3547A5, #6476D9);
    }

    /* RESPONSIVE */
    @media (max-width: 767px) {
        .jobs-hero {
            min-height: auto;
            padding: 30px 23px;
            border-radius: 18px;
        }

        .jobs-hero-decoration {
            opacity: .25;
            right: -115px;
        }

        .jobs-hero h1 {
            font-size: 27px;
        }

        .search-panel {
            padding: 19px;
        }

        .results-heading {
            align-items: flex-start;
        }

        .results-count {
            gap: 6px;
            padding: 8px;
        }

        .results-count span {
            max-width: 65px;
        }
    }
</style>
@endpush
