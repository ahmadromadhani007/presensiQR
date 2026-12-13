@extends('layouts.app')

@section('title', 'Manajemen KRS & Peserta Kelas')

@section('content')
    {{-- PAGE HEADER ALA SIPADU --}}
    <div class="d-flex flex-wrap flex-stack mb-6">
        <div class="d-flex align-items-center my-2">
            <div class="symbol symbol-45px me-4">
                <span class="symbol-label bg-light-success">
                    <i class="fas fa-user-graduate text-success fs-2"></i>
                </span>
            </div>
            <div>
                <h1 class="fs-2 fw-bolder text-gray-800 mb-1">Manajemen KRS & Peserta Kelas</h1>
                <div class="text-muted fs-7">Plotting mahasiswa peserta perkuliahan per mata kuliah dan semester aktif.</div>
            </div>
        </div>

        <div class="d-flex align-items-center my-2">
            <div class="bg-white rounded shadow-xs px-4 py-3 border">
                <span class="text-muted fw-semibold fs-7">Manajemen Data</span>
                <span class="text-muted mx-2">-</span>
                <span class="text-success fw-bold fs-7">KRS Mahasiswa</span>
            </div>
        </div>
    </div>

    {{-- MAIN CARD --}}
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center py-4">
            <h3 class="card-title fw-bold text-gray-800 m-0">Daftar Peserta Mata Kuliah (KRS)</h3>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-success fw-bold" id="btn-toggle-form-krs">
                    <i class="fas fa-user-plus me-1"></i> Daftarkan Mahasiswa
                </button>
            </div>
        </div>

        <div class="card-body">
            {{-- FORM COLLAPSE TAMBAH / EDIT PESERTA --}}
            <div class="collapse mb-6" id="form-collapse-krs">
                <div class="card border border-gray-300 shadow-none">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title m-0 fw-bold fs-6" id="form-title-krs">
                            <i class="fas fa-plus-circle me-2 text-success"></i> Plotting Peserta Mata Kuliah
                        </h5>
                    </div>
                    <div class="card-body">
                        <form id="form-krs">
                            <input type="hidden" id="id_krs_mahasiswa" name="id_krs_mahasiswa" value="">

                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label for="id_mata_kuliah" class="form-label fw-bold fs-7">Mata Kuliah <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select form-select-sm" id="id_mata_kuliah" name="id_mata_kuliah"
                                        style="width: 100%;" required>
                                        <option value="">-- Pilih Mata Kuliah --</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="semester_krs" class="form-label fw-bold fs-7">Tahun Akademik / Semester
                                        <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-sm" id="semester_krs" name="semester"
                                        style="width: 100%;" required>
                                        <option value="2026/2027 Ganjil" selected>2026/2027 Ganjil</option>
                                        <option value="2026/2027 Genap">2026/2027 Genap</option>
                                        <option value="2025/2026 Genap">2025/2026 Genap</option>
                                    </select>
                                </div>
                            </div>

                            {{-- MODE TAMBAH: MULTI-SELECT MAHASISWA --}}
                            <div class="row g-4 mb-4" id="wrapper-mhs-multiple">
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="id_mahasiswa" class="form-label fw-bold fs-7 mb-0">Pilih Mahasiswa (Bisa
                                            lebih dari satu) <span class="text-danger">*</span></label>
                                        <button type="button" class="btn btn-link btn-sm p-0 fs-8 fw-bold"
                                            id="btn-select-all-mhs">
                                            Pilih Semua Mahasiswa
                                        </button>
                                    </div>
                                    <select class="form-select form-select-sm" id="id_mahasiswa" name="id_mahasiswa[]"
                                        multiple="multiple" style="width: 100%;">
                                    </select>
                                </div>
                            </div>

                            {{-- MODE EDIT: SINGLE-SELECT MAHASISWA --}}
                            <div class="row g-4 mb-4" id="wrapper-mhs-single" style="display:none;">
                                <div class="col-md-12">
                                    <label for="id_mahasiswa_single" class="form-label fw-bold fs-7">Mahasiswa <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select form-select-sm" id="id_mahasiswa_single"
                                        name="id_mahasiswa_single" style="width: 100%;">
                                        <option value="">-- Pilih Mahasiswa --</option>
                                    </select>
                                </div>
                            </div>

                            <div class="text-end border-top pt-4">
                                <button type="button" class="btn btn-sm btn-secondary me-2" id="btn-cancel-krs">
                                    <i class="fas fa-times me-1"></i> Batal
                                </button>
                                <button type="submit" class="btn btn-sm btn-success" id="btn-save-krs">
                                    <span class="spinner-border spinner-border-sm me-2" id="loading-save-krs"
                                        style="display:none;"></span>
                                    <i class="fas fa-save me-1"></i> Simpan Peserta KRS
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- BAR PENCARIAN & FILTER ALA SIPADU --}}
            <div class="collapse show" id="pencarian-krs">
                <div class="row g-4 mb-5">
                    <div class="col-md-4">
                        <label for="cari-krs" class="form-label fw-bold text-gray-700 fs-7">Pencarian</label>
                        <div class="input-group input-group-sm">
                            <input type="text" id="cari-krs" class="form-control"
                                placeholder="Cari NIM, nama mahasiswa, atau MK...">
                            <button class="btn btn-primary px-4" type="button" id="btn-cari-krs">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label for="filter-mk" class="form-label fw-bold text-gray-700 fs-7">Filter Mata Kuliah</label>
                        <select id="filter-mk" class="form-select form-select-sm" style="width: 100%;">
                            <option value="">-- Semua Mata Kuliah --</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="filter-semester-krs" class="form-label fw-bold text-gray-700 fs-7">Filter
                            Semester</label>
                        <select id="filter-semester-krs" class="form-select form-select-sm" style="width: 100%;">
                            <option value="">-- Semua Semester --</option>
                            <option value="2026/2027 Ganjil">2026/2027 Ganjil</option>
                            <option value="2026/2027 Genap">2026/2027 Genap</option>
                            <option value="2025/2026 Genap">2025/2026 Genap</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- TABEL DATATABLES --}}
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle gy-3 gs-3 fs-7" id="table-krs">
                    <thead>
                        <tr class="fw-bold text-gray-800 bg-light border-bottom border-gray-300">
                            <th class="text-center" style="width: 5%;">No</th>
                            <th class="text-center" style="width: 13%;">NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Mata Kuliah</th>
                            <th>Dosen Pengampu</th>
                            <th class="text-center" style="width: 15%;">Semester</th>
                            <th class="text-center" style="width: 10%;"><i class="fas fa-th-large text-gray-700"></i>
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
    <script src="{{ asset('adminpage/own-js/admin_uptti/manajemen_krs/page.js') }}"></script>
@endpush
