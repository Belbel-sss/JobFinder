
@extends('layouts.admin')

@section('title', 'Perusahaan')
@section('topbar-title', 'Manajemen Perusahaan')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h3 class="page-heading">Manajemen Perusahaan</h3>
        <p class="page-subtitle mb-0">
            Kelola data perusahaan penyedia lowongan kerja.
        </p>
    </div>

    <button class="btn btn-primary" data-bs-toggle="modal"
            data-bs-target="#addCompanyModal">
        <i class="bi bi-plus-lg me-2"></i>Tambah Perusahaan
    </button>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali input:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="content-card">
    <div class="content-card-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-1">Daftar Perusahaan</h5>
            <span class="text-secondary small">
                Total {{ $companies->count() }} perusahaan
            </span>
        </div>
        <span class="badge bg-primary-subtle text-primary">
            Data Perusahaan
        </span>
    </div>

    <div class="content-card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="60">No.</th>
                        <th>Nama Perusahaan</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($companies as $company)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-semibold">
                                <i class="bi bi-building text-primary me-2"></i>
                                {{ $company->name }}
                            </td>

                            <td>{{ $company->email ?: '-' }}</td>

                            <td>{{ $company->phone ?: '-' }}</td>

                            <td>{{ $company->address ?: '-' }}</td>

                            <td>
                                <button class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editCompany{{ $company->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                <form action="{{ route('admin.companies.destroy', $company->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus perusahaan ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-5">
                                <i class="bi bi-building fs-1 d-block mb-2"></i>
                                Belum ada data perusahaan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Tambah Perusahaan --}}
<div class="modal fade" id="addCompanyModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.companies.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold">Tambah Perusahaan</h5>
                        <small class="text-secondary">
                            Masukkan informasi perusahaan baru.
                        </small>
                    </div>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Perusahaan *</label>
                            <input type="text" name="name" class="form-control"
                                   placeholder="Nama perusahaan" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control"
                                   placeholder="email@perusahaan.com">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nomor Telepon</label>
                            <input type="text" name="phone" class="form-control"
                                   placeholder="Nomor telepon">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Website</label>
                            <input type="url" name="website" class="form-control"
                                   placeholder="https://contoh.com">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Alamat</label>
                            <textarea name="address" class="form-control"
                                      rows="2" placeholder="Alamat perusahaan"></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="description" class="form-control"
                                      rows="3" placeholder="Deskripsi perusahaan"></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Perusahaan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edit Perusahaan --}}
@foreach($companies as $company)
<div class="modal fade" id="editCompany{{ $company->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.companies.update', $company->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Perusahaan</h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Perusahaan *</label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ $company->name }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="{{ $company->email }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nomor Telepon</label>
                            <input type="text" name="phone" class="form-control"
                                   value="{{ $company->phone }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Website</label>
                            <input type="url" name="website" class="form-control"
                                   value="{{ $company->website }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Alamat</label>
                            <textarea name="address" class="form-control"
                                      rows="2">{{ $company->address }}</textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="description" class="form-control"
                                      rows="3">{{ $company->description }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

@endsection
