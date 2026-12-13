@extends('layouts.app')

@section('title', 'Manajemen Mata Kuliah')

@section('content')
    {{-- PAGE HEADER ALA SIPADU --}}
    <div class="d-flex flex-wrap flex-stack mb-6">
        <div class="d-flex align-items-center my-2">
            <div class="symbol symbol-45px me-4">
                <span class="symbol-label bg-light-success">
                    <i class="fas fa-book-open text-success fs-2"></i>
                </span>
            </div>
            <div>
                <h1 class="fs-2 fw-bolder text-gray-800 mb-1">Manajemen Mata Kuliah</h1>
                <div class="text-muted fs-7">Pengaturan daftar mata kuliah, bobot SKS, semester, dan dosen pengampu.</div>
            </div>
        </div>

        <div class="d-flex align-items-center my-2">
            <div class="bg-white rounded shadow-xs px-4 py-3 border">
                <span class="text-muted fw-semibold fs-7">Manajemen Data</span>
                <span class="text-muted mx-2">-</span>
                <span class="text-success fw-bold fs-7">Data Mata Kuliah</span>
            </div>
        </div>
    </div>

    {{-- MAIN CARD --}}
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center py-4">
            <h3 class="card-title fw-bold text-gray-800 m-0">Daftar Mata Kuliah</h3>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-success fw-bold" id="btn-toggle-form-matkul">
                    <i class="fas fa-plus me-1"></i> Tambah Mata Kuliah
                </button>
            </div>
        </div>

        <div class="card-body">
            {{-- FORM COLLAPSE TAMBAH / EDIT --}}
            <div class="collapse mb-6" id="form-collapse-matkul">
                <div class="card border border-gray-300 shadow-none">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title m-0 fw-bold fs-6" id="form-title-matkul">
                            <i class="fas fa-plus-circle me-2 text-success"></i> Tambah Mata Kuliah
                        </h5>
                    </div>
                    <div class="card-body">
                        <form id="form-matkul">
                            <input type="hidden" id="id_mata_kuliah" name="id_mata_kuliah" value="">

                            <div class="row g-4 mb-4">
                                <div class="col-md-3">
                                    <label for="kode_mk" class="form-label fw-bold fs-7">Kode MK <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm text-uppercase" id="kode_mk"
                                        name="kode_mk" placeholder="Contoh: RPL001" required>
                                </div>

                                <div class="col-md-5">
                                    <label for="nama_mk" class="form-label fw-bold fs-7">Nama Mata Kuliah <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm" id="nama_mk" name="nama_mk"
                                        placeholder="Contoh: Pemrograman Web" required>
                                </div>

                                <div class="col-md-2">
                                    <label for="sks" class="form-label fw-bold fs-7">Bobot SKS <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select form-select-sm" id="sks" name="sks"
                                        style="width: 100%;" required>
                                        <option value="1">1 SKS</option>
                                        <option value="2" selected>2 SKS</option>
                                        <option value="3">3 SKS</option>
                                        <option value="4">4 SKS</option>
                                        <option value="6">6 SKS</option>
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <label for="semester" class="form-label fw-bold fs-7">Semester <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select form-select-sm" id="semester" name="semester"
                                        style="width: 100%;" required>
                                        @for ($i = 1; $i <= 8; $i++)
                                            <option value="{{ $i }}">Semester {{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>

                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label for="id_dosen" class="form-label fw-bold fs-7">Dosen Pengampu</label>
                                    <select class="form-select form-select-sm" id="id_dosen" name="id_dosen"
                                        style="width: 100%;">
                                        <option value="">-- Pilih Dosen Pengampu (Opsional) --</option>
                                    </select>
                                </div>

                                <div class="col-md-4" id="edit-only-fields-matkul" style="display:none;">
                                    <label class="form-label fw-bold fs-7 d-block">Status Mata Kuliah</label>
                                    <div class="form-check form-switch form-check-custom form-check-solid mt-2">
                                        <input class="form-check-input h-20px w-35px" type="checkbox" id="is_active_mk"
                                            checked>
                                        <label class="form-check-label fw-semibold text-gray-700 fs-7"
                                            for="is_active_mk">Aktif Ditawarkan</label>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end border-top pt-4">
                                <button type="button" class="btn btn-sm btn-secondary me-2" id="btn-cancel-matkul">
                                    <i class="fas fa-times me-1"></i> Batal
                                </button>
                                <button type="submit" class="btn btn-sm btn-success" id="btn-save-matkul">
                                    <span class="spinner-border spinner-border-sm me-2" id="loading-save-matkul"
                                        style="display:none;"></span>
                                    <i class="fas fa-save me-1"></i> Simpan Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- BAR PENCARIAN & FILTER ALA SIPADU --}}
            <div class="collapse show" id="pencarian-matkul">
                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <label for="cari-matkul" class="form-label fw-bold text-gray-700 fs-7">Pencarian</label>
                        <div class="input-group input-group-sm">
                            <input type="text" id="cari-matkul" class="form-control"
                                placeholder="Cari kode MK, nama mata kuliah, atau nama dosen...">
                            <button class="btn btn-primary px-4" type="button" id="btn-cari-matkul">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="filter-semester" class="form-label fw-bold text-gray-700 fs-7">Filter Semester</label>
                        <select id="filter-semester" class="form-select form-select-sm" style="width: 100%;">
                            <option value="">-- Semua Semester --</option>
                            @for ($i = 1; $i <= 8; $i++)
                                <option value="{{ $i }}">Semester {{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
            </div>

            {{-- TABEL DATATABLES --}}
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle gy-3 gs-3 fs-7"
                    id="table-matkul">
                    <thead>
                        <tr class="fw-bold text-gray-800 bg-light border-bottom border-gray-300">
                            <th class="text-center" style="width: 5%;">No</th>
                            <th class="text-center" style="width: 12%;">Kode MK</th>
                            <th>Nama Mata Kuliah</th>
                            <th>Dosen Pengampu</th>
                            <th class="text-center" style="width: 10%;">SKS</th>
                            <th class="text-center" style="width: 12%;">Semester</th>
                            <th class="text-center" style="width: 9%;">Status</th>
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
    <script src="{{ asset('adminpage/own-js/admin_uptti/manajemen_matkul/page.js') }}"></script>
@endpush
