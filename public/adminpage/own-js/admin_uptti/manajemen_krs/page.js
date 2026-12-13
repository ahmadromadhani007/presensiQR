jQuery.page = {
    data: {
        table_krs: null,
        api_url: "/api/krs",
        api_mk_url: "/api/mata-kuliah",
        api_mhs_url: "/api/users?role=mahasiswa",
    },

    init: function () {
        var self = this;
        self.initSelect2();
        self.loadDropdownOptions();
        self.initTables();
        self.setEvents();
    },

    initSelect2: function () {
        if ($.fn.select2) {
            $("#id_mata_kuliah").select2({
                placeholder: "-- Pilih Mata Kuliah --",
                allowClear: true,
            });

            $("#semester_krs").select2({
                minimumResultsForSearch: Infinity,
            });

            $("#id_mahasiswa").select2({
                placeholder:
                    "Ketik NIM atau Nama Mahasiswa (bisa pilih banyak)...",
                closeOnSelect: false,
            });

            $("#id_mahasiswa_single").select2({
                placeholder: "-- Pilih Mahasiswa --",
                allowClear: true,
            });

            $("#filter-mk").select2({
                placeholder: "-- Semua Mata Kuliah --",
                allowClear: true,
            });

            $("#filter-semester-krs").select2({
                placeholder: "-- Semua Semester --",
                allowClear: true,
                minimumResultsForSearch: Infinity,
            });
        }
    },

    loadDropdownOptions: function () {
        var self = this;

        $.ajax({
            url: self.data.api_mk_url,
            type: "GET",
            headers: { Accept: "application/json" },
            success: function (json) {
                if (json && json.status === true && Array.isArray(json.data)) {
                    var $formMk = $("#id_mata_kuliah");
                    var $filterMk = $("#filter-mk");

                    $formMk
                        .empty()
                        .append(
                            '<option value="">-- Pilih Mata Kuliah --</option>',
                        );
                    $filterMk
                        .empty()
                        .append(
                            '<option value="">-- Semua Mata Kuliah --</option>',
                        );

                    json.data.forEach(function (mk) {
                        var dosenInfo = mk.nama_dosen
                            ? " (" + self.esc(mk.nama_dosen) + ")"
                            : "";
                        var label =
                            self.esc(mk.kode_mk) +
                            " - " +
                            self.esc(mk.nama_mk) +
                            dosenInfo;
                        $formMk.append(
                            '<option value="' +
                                mk.id_mata_kuliah +
                                '">' +
                                label +
                                "</option>",
                        );
                        $filterMk.append(
                            '<option value="' +
                                mk.id_mata_kuliah +
                                '">' +
                                label +
                                "</option>",
                        );
                    });
                }
            },
        });

        $.ajax({
            url: self.data.api_mhs_url,
            type: "GET",
            headers: { Accept: "application/json" },
            success: function (json) {
                if (json && json.status === true && Array.isArray(json.data)) {
                    var $mhsMulti = $("#id_mahasiswa");
                    var $mhsSingle = $("#id_mahasiswa_single");

                    $mhsMulti.empty();
                    $mhsSingle
                        .empty()
                        .append(
                            '<option value="">-- Pilih Mahasiswa --</option>',
                        );

                    json.data.forEach(function (m) {
                        var label =
                            self.esc(m.nim_nidn) +
                            " - " +
                            self.esc(m.nama_lengkap);
                        $mhsMulti.append(
                            '<option value="' +
                                m.id_user +
                                '">' +
                                label +
                                "</option>",
                        );
                        $mhsSingle.append(
                            '<option value="' +
                                m.id_user +
                                '">' +
                                label +
                                "</option>",
                        );
                    });
                }
            },
        });
    },

    esc: function (val) {
        if (val === null || val === undefined || val === "") return "-";
        return $("<div>").text(val).html();
    },

    showForm: function () {
        $("#pencarian-krs").removeClass("show").hide();
        $("#form-collapse-krs").addClass("show").slideDown(200);
    },

    hideForm: function () {
        $("#form-collapse-krs").removeClass("show").slideUp(200);
        $("#pencarian-krs").addClass("show").show();
    },

    initTables: function () {
        var self = this;

        self.data.table_krs = $("#table-krs").DataTable({
            ajax: {
                url: self.data.api_url,
                type: "GET",
                headers: { Accept: "application/json" },
                data: function (d) {
                    d.id_mata_kuliah = $("#filter-mk").val();
                    d.semester = $("#filter-semester-krs").val();
                    d.search = $("#cari-krs").val();
                },
                dataSrc: function (json) {
                    if (!json || json.status !== true) return [];
                    return json.data || [];
                },
            },
            columns: [
                {
                    data: null,
                    searchable: false,
                    orderable: false,
                    className: "text-center align-middle",
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    },
                },
                {
                    data: "nim_mahasiswa",
                    className: "text-center align-middle fw-bold text-gray-800",
                    render: function (data) {
                        return self.esc(data);
                    },
                },
                {
                    data: "nama_mahasiswa",
                    className:
                        "text-start align-middle fw-semibold text-gray-800",
                    render: function (data) {
                        return self.esc(data);
                    },
                },
                {
                    data: "nama_mk",
                    className: "text-start align-middle",
                    render: function (data, type, row) {
                        return (
                            '<span class="badge badge-light-primary text-primary fw-bold me-1">' +
                            self.esc(row.kode_mk) +
                            "</span> " +
                            '<span class="fw-semibold text-gray-800">' +
                            self.esc(data) +
                            "</span>"
                        );
                    },
                },
                {
                    data: "nama_dosen",
                    className: "text-start align-middle text-gray-700",
                    render: function (data) {
                        return data
                            ? self.esc(data)
                            : '<span class="text-muted fst-italic">Belum ditentukan</span>';
                    },
                },
                {
                    data: "semester",
                    className: "text-center align-middle",
                    render: function (data) {
                        return (
                            '<span class="badge badge-light-info text-info fw-bold px-3 py-2 fs-8">' +
                            self.esc(data) +
                            "</span>"
                        );
                    },
                },
                {
                    data: null,
                    searchable: false,
                    orderable: false,
                    className: "text-center align-middle text-nowrap",
                    render: function () {
                        return (
                            '<button type="button" title="Edit KRS" class="btn btn-icon btn-sm btn-warning btn-edit me-1" style="width:30px;height:30px;">' +
                            '<i class="fas fa-edit fs-8"></i>' +
                            "</button>" +
                            '<button type="button" title="Hapus dari KRS" class="btn btn-icon btn-sm btn-danger btn-delete" style="width:30px;height:30px;">' +
                            '<i class="fas fa-trash fs-8"></i>' +
                            "</button>"
                        );
                    },
                },
            ],
            paging: true,
            processing: true,
            pageLength: 10,
            ordering: false,
            lengthChange: false,
            autoWidth: false,
            sDom: "ltipr",
            language: {
                emptyTable: "Belum ada data mahasiswa terdaftar di KRS",
                processing: "Memuat data...",
                zeroRecords: "Tidak ada data yang cocok",
            },
        });
    },

    setEvents: function () {
        var self = this;

        $("#btn-toggle-form-krs").on("click", function () {
            self.resetForm();
            self.setFormMode("tambah");
            self.showForm();
        });

        $("#btn-cancel-krs").on("click", function () {
            self.resetForm();
            self.hideForm();
        });

        $("#btn-select-all-mhs").on("click", function () {
            var allVals = [];
            $("#id_mahasiswa option").each(function () {
                allVals.push($(this).val());
            });
            $("#id_mahasiswa").val(allVals).trigger("change");
        });

        $("#filter-mk, #filter-semester-krs").on("change", function () {
            self.data.table_krs.ajax.reload();
        });

        $("#btn-cari-krs").on("click", function () {
            self.data.table_krs.ajax.reload();
        });

        $("#cari-krs")
            .on("keyup", function () {
                if (this.value === "") self.data.table_krs.ajax.reload();
            })
            .on("keypress", function (e) {
                if (e.which === 13) self.data.table_krs.ajax.reload();
            });

        $("#form-krs").on("submit", function (e) {
            e.preventDefault();
            self.saveKrs();
        });

        $("#table-krs").on("click", "button.btn-edit", function () {
            var rowData = self.data.table_krs.row($(this).closest("tr")).data();
            self.editKrs(rowData);
        });

        $("#table-krs").on("click", "button.btn-delete", function () {
            var rowData = self.data.table_krs.row($(this).closest("tr")).data();
            self.confirmDeleteKrs(rowData);
        });
    },

    saveKrs: function () {
        var self = this;
        var idKrs = $("#id_krs_mahasiswa").val();
        var isEdit = Boolean(idKrs);

        var payload = {
            id_mata_kuliah: parseInt($("#id_mata_kuliah").val(), 10),
            semester: $("#semester_krs").val(),
        };

        if (isEdit) {
            payload.id_mahasiswa = parseInt(
                $("#id_mahasiswa_single").val(),
                10,
            );
            if (!payload.id_mahasiswa) {
                $.alert({
                    title: "Validasi",
                    type: "red",
                    content: "Silakan pilih mahasiswa terlebih dahulu.",
                });
                return;
            }
        } else {
            payload.id_mahasiswa = ($("#id_mahasiswa").val() || []).map(Number);
            if (payload.id_mahasiswa.length === 0) {
                $.alert({
                    title: "Validasi",
                    type: "red",
                    content: "Silakan pilih minimal 1 mahasiswa.",
                });
                return;
            }
        }

        $.ajax({
            url: isEdit ? self.data.api_url + "/" + idKrs : self.data.api_url,
            method: isEdit ? "PUT" : "POST",
            contentType: "application/json",
            headers: { Accept: "application/json" },
            data: JSON.stringify(payload),
            beforeSend: function () {
                $("#loading-save-krs").show();
                $("#btn-save-krs").prop("disabled", true);
            },
            success: function (response) {
                if (response.status === true) {
                    $.alert({
                        title: "Berhasil",
                        type: "green",
                        content:
                            response.message || "Data KRS berhasil disimpan.",
                    });
                    self.hideForm();
                    self.resetForm();
                    self.data.table_krs.ajax.reload(null, false);
                } else {
                    $.alert({
                        title: "Gagal",
                        type: "red",
                        content: response.message || "Gagal menyimpan KRS.",
                    });
                }
            },
            error: function (xhr) {
                var msg = "Terjadi kesalahan pada server.";
                if (
                    xhr.status === 422 &&
                    xhr.responseJSON &&
                    xhr.responseJSON.errors
                ) {
                    msg = Object.values(xhr.responseJSON.errors)
                        .flat()
                        .join("<br>");
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                $.alert({ title: "Error", type: "red", content: msg });
            },
            complete: function () {
                $("#loading-save-krs").hide();
                $("#btn-save-krs").prop("disabled", false);
            },
        });
    },

    editKrs: function (row) {
        var self = this;

        self.resetForm();
        self.setFormMode("edit");

        $("#id_krs_mahasiswa").val(row.id_krs_mahasiswa || "");
        $("#id_mata_kuliah")
            .val(String(row.id_mata_kuliah || ""))
            .trigger("change");
        $("#semester_krs")
            .val(row.semester || "2026/2027 Ganjil")
            .trigger("change");
        $("#id_mahasiswa_single")
            .val(String(row.id_mahasiswa || ""))
            .trigger("change");

        self.showForm();
    },

    confirmDeleteKrs: function (row) {
        var self = this;
        $.confirm({
            title: "Konfirmasi Hapus Peserta",
            type: "red",
            content:
                "Keluarkan mahasiswa berikut dari mata kuliah <strong>" +
                self.esc(row.nama_mk) +
                "</strong>?<br><br>" +
                "<strong>" +
                self.esc(row.nim_mahasiswa) +
                " - " +
                self.esc(row.nama_mahasiswa) +
                "</strong>",
            buttons: {
                hapus: {
                    text: '<i class="fas fa-trash me-1"></i>Ya, Hapus',
                    btnClass: "btn-danger",
                    action: function () {
                        self.deleteKrs(row.id_krs_mahasiswa);
                    },
                },
                batal: {
                    text: "Batal",
                    btnClass: "btn-secondary",
                },
            },
        });
    },

    deleteKrs: function (idKrs) {
        var self = this;

        $.ajax({
            url: self.data.api_url + "/" + idKrs,
            method: "DELETE",
            headers: { Accept: "application/json" },
            success: function (response) {
                if (response.status === true) {
                    $.alert({
                        title: "Berhasil",
                        type: "green",
                        content: response.message || "Data berhasil dihapus.",
                    });
                    if ($("#id_krs_mahasiswa").val() == idKrs) {
                        self.resetForm();
                        self.hideForm();
                    }
                    self.data.table_krs.ajax.reload(null, false);
                } else {
                    $.alert({
                        title: "Gagal",
                        type: "red",
                        content: response.message || "Gagal menghapus data.",
                    });
                }
            },
            error: function () {
                $.alert({
                    title: "Error",
                    type: "red",
                    content: "Gagal menghapus data.",
                });
            },
        });
    },

    setFormMode: function (mode) {
        if (mode === "edit") {
            $("#form-title-krs").html(
                '<i class="fas fa-edit me-2 text-warning"></i> Edit Data KRS Mahasiswa',
            );
            $("#wrapper-mhs-multiple").hide();
            $("#wrapper-mhs-single").show();
            $("#btn-save-krs").html(
                '<span class="spinner-border spinner-border-sm me-2" id="loading-save-krs" style="display:none;"></span>' +
                    '<i class="fas fa-save me-1"></i> Update Data',
            );
        } else {
            $("#form-title-krs").html(
                '<i class="fas fa-plus-circle me-2 text-success"></i> Plotting Peserta Mata Kuliah',
            );
            $("#wrapper-mhs-single").hide();
            $("#wrapper-mhs-multiple").show();
            $("#btn-save-krs").html(
                '<span class="spinner-border spinner-border-sm me-2" id="loading-save-krs" style="display:none;"></span>' +
                    '<i class="fas fa-save me-1"></i> Simpan Peserta KRS',
            );
        }
    },

    resetForm: function () {
        $("#form-krs")[0].reset();
        $("#id_krs_mahasiswa").val("");
        $("#id_mata_kuliah").val("").trigger("change");
        $("#semester_krs").val("2026/2027 Ganjil").trigger("change");
        $("#id_mahasiswa").val([]).trigger("change");
        $("#id_mahasiswa_single").val("").trigger("change");
        this.setFormMode("tambah");
    },
};

$(document).ready(function () {
    jQuery.page.init();
});
