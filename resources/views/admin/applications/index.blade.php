@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="page-heading mb-1">
        Lamaran Masuk
    </div>
    <p class="page-subtitle mb-4">
        Kelola dan pantau lamaran yang dikirim oleh pencari kerja.
    </p>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="content-card">
        <div class="content-card-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1">Daftar Pelamar</h5>
                <small class="text-muted">
                    Total {{ $applications->total() }} lamaran
                </small>
            </div>
        </div>

        <div class="content-card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Pelamar</th>
                            <th>Lowongan</th>
                            <th>Perusahaan</th>
                            <th>Tanggal Melamar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($applications as $application)
                            <tr>
                                <td>
                                    {{ $applications->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $application->user->name ?? 'Pengguna tidak ditemukan' }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $application->user->email ?? '-' }}
                                    </small>
                                </td>

                                <td>
                                    {{ $application->job->title ?? 'Lowongan tidak ditemukan' }}
                                </td>

                                <td>
                                    {{ $application->job->company->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $application->applied_at
                                        ? $application->applied_at->format('d-m-Y H:i')
                                        : $application->created_at->format('d-m-Y H:i') }}
                                </td>

                                <td>
                                    @if ($application->status === 'pending')
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @elseif ($application->status === 'reviewed')
                                        <span class="badge bg-info text-dark">Ditinjau</span>
                                    @elseif ($application->status === 'accepted')
                                        <span class="badge bg-success">Diterima</span>
                                    @elseif ($application->status === 'rejected')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($application->status) }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('admin.applications.show', $application->id) }}"
                                       class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye me-1"></i>
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        Belum ada lamaran yang masuk.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $applications->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
