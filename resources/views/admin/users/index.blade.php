@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
    {{-- PAGE HEADER ALA SIPADU --}}
    <div class="d-flex flex-wrap flex-stack mb-6">
        <div class="d-flex align-items-center my-2">
            <div class="symbol symbol-45px me-4">
                <span class="symbol-label bg-light-success">
                    <i class="fas fa-users text-success fs-2"></i>
                </span>
            </div>
            <div>
                <h1 class="fs-2 fw-bolder text-gray-800 mb-1">Manajemen Pengguna</h1>
                <div class="text-muted fs-7">Pengaturan data akun Admin, Dosen, dan Mahasiswa untuk sistem Presensi QR.</div>
            </div>
        </div>

        <div class="d-flex align-items-center my-2">
            <div class="bg-white rounded shadow-xs px-4 py-3 border">
                <span class="text-muted fw-semibold fs-7">Manajemen Data</span>
                <span class="text-muted mx-2">-</span>
                <span class="text-success fw-bold fs-7">Data Pengguna</span>
            </div>
        </div>
    </div>

    {{-- MAIN CARD --}}
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center py-4">
            <h3 class="card-title fw-bold text-gray-800 m-0">Daftar Pengguna</h3>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-success fw-bold" id="btn-toggle-form-users">
                    <i class="fas fa-plus me-1"></i> Tambah Pengguna
                </button>
            </div>
        </div>

        <div class="card-body">
            {{-- FORM COLLAPSE TAMBAH / EDIT --}}
            <div class="collapse mb-6" id="form-collapse-users">
                <div class="card border border-gray-300 shadow-none">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title m-0 fw-bold fs-6" id="form-title-users">
                            <i class="fas fa-plus-circle me-2 text-success"></i> Tambah Pengguna
                        </h5>
                    </div>
                    <div class="card-body">
                        <form id="form-users">
                            <input type="hidden" id="id_user" name="id_user" value="">

                            <div class="row g-4 mb-4">
                                <div class="col-md-4">
                                    <label for="nim_nidn" class="form-label fw-bold fs-7">NIM / NIDN <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm" id="nim_nidn"
                                        name="nim_nidn" placeholder="Contoh: 21102001" required>
                                </div>

                                <div class="col-md-4">
                                    <label for="nama_lengkap" class="form-label fw-bold fs-7">Nama Lengkap <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm" id="nama_lengkap"
                                        name="nama_lengkap" placeholder="Nama lengkap & gelar" required>
                                </div>

                                <div class="col-md-4">
                                    <label for="email" class="form-label fw-bold fs-7">Email <span
                                            class="text-danger">*</span></label>
                                    <input type="email" class="form-control form-control-sm" id="email" name="email"
                                        placeholder="nama@itsmandala.ac.id" required>
                                </div>
                            </div>

                            <div class="row g-4 mb-4">
                                <div class="col-md-4">
                                    <label for="role" class="form-label fw-bold fs-7">Role <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select form-select-sm" id="role" name="role"
                                        style="width: 100%;" required>
                                        <option value="mahasiswa">Mahasiswa</option>
                                        <option value="dosen">Dosen</option>
                                        <option value="admin">Admin</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label for="password" class="form-label fw-bold fs-7" id="label-password">Password <span
                                            class="text-danger">*</span></label>
                                    <input type="password" class="form-control form-control-sm" id="password"
                                        name="password" placeholder="Minimal 6 karakter" required>
                                    <small class="form-text text-muted" id="hint-password" style="display:none;">Kosongkan
                                        jika tidak ingin mengubah password.</small>
                                </div>

                                <div class="col-md-4" id="edit-only-fields" style="display:none;">
                                    <label class="form-label fw-bold fs-7 d-block">Pengaturan Akun</label>
                                    <div class="d-flex align-items-center gap-5 mt-2">
                                        <div class="form-check form-switch form-check-custom form-check-solid">
                                            <input class="form-check-input h-20px w-35px" type="checkbox" id="is_active"
                                                checked>
                                            <label class="form-check-label fw-semibold text-gray-700 fs-7"
                                                for="is_active">Status Aktif</label>
                                        </div>
                                        <div class="form-check form-check-custom form-check-solid">
                                            <input class="form-check-input h-20px w-20px" type="checkbox"
                                                id="reset_device">
                                            <label class="form-check-label text-warning fw-bold fs-7"
                                                for="reset_device">Reset Device</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end border-top pt-4">
                                <button type="button" class="btn btn-sm btn-secondary me-2" id="btn-cancel-users">
                                    <i class="fas fa-times me-1"></i> Batal
                                </button>
                                <button type="submit" class="btn btn-sm btn-success" id="btn-save-users">
                                    <span class="spinner-border spinner-border-sm me-2" id="loading-save-users"
                                        style="display:none;"></span>
                                    <i class="fas fa-save me-1"></i> Simpan Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- BAR PENCARIAN & FILTER ALA SIPADU --}}
            <div class="collapse show" id="pencarian-users">
                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <label for="cari-users" class="form-label fw-bold text-gray-700 fs-7">Pencarian</label>
                        <div class="input-group input-group-sm">
                            <input type="text" id="cari-users" class="form-control"
                                placeholder="Cari NIM/NIDN, nama lengkap, atau email pengguna...">
                            <button class="btn btn-primary px-4" type="button" id="btn-cari-users">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="filter-role" class="form-label fw-bold text-gray-700 fs-7">Filter Role</label>
                        <select id="filter-role" class="form-select form-select-sm" style="width: 100%;">
                            <option value="">-- Semua Role --</option>
                            <option value="admin">Admin</option>
                            <option value="dosen">Dosen</option>
                            <option value="mahasiswa">Mahasiswa</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- TABEL DATATABLES ALA SIPADU --}}
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle gy-3 gs-3 fs-7"
                    id="table-users">
                    <thead>
                        <tr class="fw-bold text-gray-800 bg-light border-bottom border-gray-300">
                            <th class="text-center" style="width: 5%;">#</th>
                            <th class="text-center" style="width: 15%;">NIM / NIDN</th>
                            <th>Nama Lengkap & Email</th>
                            <th class="text-center" style="width: 12%;">Role</th>
                            <th class="text-center" style="width: 14%;">Device ID</th>
                            <th class="text-center" style="width: 10%;">Status</th>
                            <th class="text-center" style="width: 11%;"><i class="fas fa-th-large text-gray-700"></i>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700"></tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('adminpage/own-js/admin_uptti/manajemen_users/page.js') }}"></script>
@endpush
