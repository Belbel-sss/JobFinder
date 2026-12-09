@extends('layouts.admin')

@section('title', 'Manajemen Lowongan')
@section('topbar-title', 'Manajemen Lowongan Kerja')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h4 class="page-heading">Manajemen Lowongan Kerja</h4>
        <p class="page-subtitle mb-0">
            Kelola informasi lowongan pekerjaan yang tersedia.
        </p>
    </div>

    <button type="button" class="btn btn-primary"
            data-bs-toggle="modal" data-bs-target="#addJobModal">
        <i class="bi bi-plus-lg me-2"></i>Tambah Lowongan
    </button>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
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
        <strong>Periksa kembali data yang dimasukkan:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="content-card">
    <div class="content-card-header">
        <h6 class="fw-bold mb-0">Daftar Lowongan</h6>
        <small class="text-muted">Total {{ $jobs->count() }} lowongan</small>
    </div>

    <div class="content-card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Posisi</th>
                        <th>Perusahaan</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($jobs as $job)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <div class="fw-semibold">{{ $job->title }}</div>
                                <small class="text-muted">
                                    {{ $job->employment_type }}
                                </small>
                            </td>

                            <td>{{ $job->company->name ?? '-' }}</td>
                            <td>{{ $job->category->name ?? '-' }}</td>
                            <td>{{ $job->location }}</td>

                            <td>
                                @if($job->status === 'published')
                                    <span class="badge bg-success">Published</span>
                                @elseif($job->status === 'closed')
                                    <span class="badge bg-secondary">Closed</span>
                                @else
                                    <span class="badge bg-warning text-dark">Draft</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-1">
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editJob{{ $job->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <form action="{{ route('admin.jobs.destroy', $job->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus lowongan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- MODAL EDIT -->
                        <div class="modal fade" id="editJob{{ $job->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                <div class="modal-content">

                                    <form action="{{ route('admin.jobs.update', $job->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Lowongan Kerja</h5>
                                            <button type="button" class="btn-close"
                                                    data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="row g-3">

                                                <div class="col-md-6">
                                                    <label class="form-label">Perusahaan</label>
                                                    <select name="company_id" class="form-select" required>
                                                        @foreach($companies as $company)
                                                            <option value="{{ $company->id }}"
                                                                @selected($job->company_id == $company->id)>
                                                                {{ $company->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label">Kategori</label>
                                                    <select name="category_id" class="form-select" required>
                                                        @foreach($categories as $category)
                                                            <option value="{{ $category->id }}"
                                                                @selected($job->category_id == $category->id)>
                                                                {{ $category->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-12">
                                                    <label class="form-label">Nama Posisi</label>
                                                    <input type="text" name="title"
                                                           class="form-control"
                                                           value="{{ $job->title }}" required>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label">Lokasi</label>
                                                    <input type="text" name="location"
                                                           class="form-control"
                                                           value="{{ $job->location }}" required>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label">Jenis Pekerjaan</label>
                                                    <select name="employment_type" class="form-select" required>
                                                        @foreach(['Full-time', 'Part-time', 'Contract', 'Internship', 'Freelance'] as $type)
                                                            <option value="{{ $type }}"
                                                                @selected($job->employment_type === $type)>
                                                                {{ $type }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label">Gaji Minimum (Rp)</label>
                                                    <input type="number" name="salary_min"
                                                           class="form-control"
                                                           min="0" step="1"
                                                           placeholder="Contoh: 3000000"
                                                           value="{{ $job->salary_min }}">
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label">Gaji Maksimum (Rp)</label>
                                                    <input type="number" name="salary_max"
                                                           class="form-control"
                                                           min="0" step="1"
                                                           placeholder="Contoh: 5000000"
                                                           value="{{ $job->salary_max }}">
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label">Batas Lamaran</label>
                                                    <input type="date" name="deadline"
                                                           class="form-control"
                                                           value="{{ $job->deadline?->format('Y-m-d') }}">
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label">Status</label>
                                                    <select name="status" class="form-select" required>
                                                        <option value="draft" @selected($job->status === 'draft')>Draft</option>
                                                        <option value="published" @selected($job->status === 'published')>Published</option>
                                                        <option value="closed" @selected($job->status === 'closed')>Closed</option>
                                                    </select>
                                                </div>

                                                <div class="col-12">
                                                    <label class="form-label">Deskripsi Pekerjaan</label>
                                                    <textarea name="description"
                                                              class="form-control"
                                                              rows="4" required>{{ $job->description }}</textarea>
                                                </div>

                                                <div class="col-12">
                                                    <label class="form-label">Persyaratan</label>
                                                    <textarea name="requirements"
                                                              class="form-control"
                                                              rows="4">{{ $job->requirements }}</textarea>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light"
                                                    data-bs-dismiss="modal">
                                                Batal
                                            </button>

                                            <button type="submit" class="btn btn-primary">
                                                <i class="bi bi-save me-1"></i>
                                                Simpan Perubahan
                                            </button>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada data lowongan kerja.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH LOWONGAN -->
<div class="modal fade" id="addJobModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">

            <form action="{{ route('admin.jobs.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Lowongan Kerja</h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Perusahaan</label>
                            <select name="company_id" class="form-select" required>
                                <option value="">Pilih Perusahaan</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}">
                                        {{ $company->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kategori</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Nama Posisi</label>
                            <input type="text" name="title"
                                   class="form-control"
                                   placeholder="Contoh: Web Developer" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Lokasi</label>
                            <input type="text" name="location"
                                   class="form-control"
                                   placeholder="Contoh: Manado" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Jenis Pekerjaan</label>
                            <select name="employment_type" class="form-select" required>
                                <option value="">Pilih Jenis Pekerjaan</option>
                                <option value="Full-time">Full-time</option>
                                <option value="Part-time">Part-time</option>
                                <option value="Contract">Contract</option>
                                <option value="Internship">Internship</option>
                                <option value="Freelance">Freelance</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Gaji Minimum (Rp)</label>
                            <input type="number" name="salary_min"
                                   class="form-control"
                                   min="0" step="1"
                                   placeholder="Contoh: 3000000">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Gaji Maksimum (Rp)</label>
                            <input type="number" name="salary_max"
                                   class="form-control"
                                   min="0" step="1"
                                   placeholder="Contoh: 5000000">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Batas Lamaran</label>
                            <input type="date" name="deadline"
                                   class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                                <option value="closed">Closed</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Deskripsi Pekerjaan</label>
                            <textarea name="description" class="form-control"
                                      rows="4" required></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Persyaratan</label>
                            <textarea name="requirements" class="form-control"
                                      rows="4"></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Lowongan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection
