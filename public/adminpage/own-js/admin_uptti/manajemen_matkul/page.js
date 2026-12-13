jQuery.page = {
    data: {
        table_matkul: null,
        filter_semester: $("#filter-semester"),
        api_url: "/api/mata-kuliah",
        api_dosen_url: "/api/users?role=dosen",
    },

    init: function () {
        var self = this;
        self.initSelect2();
        self.loadDosenOptions();
        self.initTables();
        self.setEvents();
    },

    /* ─────────────────────────────────────────
     * INISIALISASI SELECT2 & LOAD DOSEN
     * ───────────────────────────────────────── */
    initSelect2: function () {
        if ($.fn.select2) {
            $("#filter-semester").select2({
                placeholder: "-- Semua Semester --",
                allowClear: true,
                minimumResultsForSearch: Infinity,
            });

            $("#sks").select2({
                minimumResultsForSearch: Infinity,
            });

            $("#semester").select2({
                minimumResultsForSearch: Infinity,
            });

            $("#id_dosen").select2({
                placeholder: "-- Pilih Dosen Pengampu (Opsional) --",
                allowClear: true,
            });
        }
    },

    loadDosenOptions: function () {
        var self = this;
        $.ajax({
            url: self.data.api_dosen_url,
            type: "GET",
            headers: { Accept: "application/json" },
            success: function (json) {
                if (json && json.status === true && Array.isArray(json.data)) {
                    var $select = $("#id_dosen");
                    $select
                        .empty()
                        .append(
                            '<option value="">-- Pilih Dosen Pengampu (Opsional) --</option>',
                        );
                    json.data.forEach(function (dosen) {
                        var label =
                            self.esc(dosen.nim_nidn) +
                            " - " +
                            self.esc(dosen.nama_lengkap);
                        $select.append(
                            '<option value="' +
                                dosen.id_user +
                                '">' +
                                label +
                                "</option>",
                        );
                    });
                }
            },
        });
    },

    /* ─────────────────────────────────────────
     * HELPER ESCAPE HTML & TOGGLE FORM
     * ───────────────────────────────────────── */
    esc: function (val) {
        if (val === null || val === undefined || val === "") return "-";
        return $("<div>").text(val).html();
    },

    showForm: function () {
        $("#pencarian-matkul").removeClass("show").hide();
        $("#form-collapse-matkul").addClass("show").slideDown(200);
    },

    hideForm: function () {
        $("#form-collapse-matkul").removeClass("show").slideUp(200);
        $("#pencarian-matkul").addClass("show").show();
    },

    /* ─────────────────────────────────────────
     * DATATABLE
     * ───────────────────────────────────────── */
    initTables: function () {
        var self = this;

        self.data.table_matkul = $("#table-matkul").DataTable({
            ajax: {
                url: self.data.api_url,
                type: "GET",
                headers: { Accept: "application/json" },
                data: function (d) {
                    d.semester = self.data.filter_semester.val();
                    d.search = $("#cari-matkul").val();
                },
                dataSrc: function (json) {
                    if (!json || json.status !== true) return [];
                    return json.data || [];
                },
                error: function (xhr) {
                    console.error(
                        "Error load API mata-kuliah:",
                        xhr.responseText,
                    );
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
                    data: "kode_mk",
                    className: "text-center align-middle fw-bold text-gray-800",
                    render: function (data) {
                        return self.esc(data);
                    },
                },
                {
                    data: "nama_mk",
                    className:
                        "text-start align-middle fw-semibold text-gray-800",
                    render: function (data) {
                        return self.esc(data);
                    },
                },
                {
                    data: "nama_dosen",
                    className: "text-start align-middle",
                    render: function (data, type, row) {
                        if (!data)
                            return '<span class="text-muted fst-italic">Belum ditentukan</span>';
                        return (
                            '<span class="fw-semibold text-gray-800">' +
                            self.esc(data) +
                            "</span>" +
                            '<br><small class="text-muted">NIDN: ' +
                            self.esc(row.nidn_dosen) +
                            "</small>"
                        );
                    },
                },
                {
                    data: "sks",
                    searchable: false,
                    className: "text-center align-middle",
                    render: function (data) {
                        return (
                            '<span class="badge badge-primary px-3 py-2 fs-8">' +
                            self.esc(data) +
                            " SKS</span>"
                        );
                    },
                },
                {
                    data: "semester",
                    searchable: false,
                    className: "text-center align-middle",
                    render: function (data) {
                        return (
                            '<span class="badge badge-light-info text-info fw-bold px-3 py-2 fs-8">Semester ' +
                            self.esc(data) +
                            "</span>"
                        );
                    },
                },
                {
                    data: "is_active",
                    searchable: false,
                    className: "text-center align-middle",
                    render: function (data) {
                        if (data === true || data === "t" || data == 1) {
                            return '<span class="badge badge-success px-3 py-2 fs-8">Aktif</span>';
                        }
                        return '<span class="badge badge-secondary px-3 py-2 fs-8">Nonaktif</span>';
                    },
                },
                {
                    data: null,
                    searchable: false,
                    orderable: false,
                    className: "text-center align-middle text-nowrap",
                    render: function () {
                        return (
                            '<button type="button" title="Edit Mata Kuliah" class="btn btn-icon btn-sm btn-warning btn-edit me-1" style="width:30px;height:30px;">' +
                            '<i class="fas fa-edit fs-8"></i>' +
                            "</button>" +
                            '<button type="button" title="Hapus Mata Kuliah" class="btn btn-icon btn-sm btn-danger btn-delete" style="width:30px;height:30px;">' +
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
                emptyTable: "Tidak ditemukan data",
                processing: "Memuat data...",
                zeroRecords: "Tidak ada data yang cocok",
            },
        });
    },

    /* ─────────────────────────────────────────
     * EVENTS
     * ───────────────────────────────────────── */
    setEvents: function () {
        var self = this;

        $("#btn-toggle-form-matkul").on("click", function () {
            self.resetForm();
            self.setFormMode("tambah");
            self.showForm();
        });

        $("#btn-cancel-matkul").on("click", function () {
            self.resetForm();
            self.hideForm();
        });

        self.data.filter_semester.on("change", function () {
            self.data.table_matkul.ajax.reload();
        });

        $("#btn-cari-matkul").on("click", function () {
            self.data.table_matkul.ajax.reload();
        });

        $("#cari-matkul")
            .on("keyup", function () {
                if (this.value === "") self.data.table_matkul.ajax.reload();
            })
            .on("keypress", function (e) {
                if (e.which === 13) self.data.table_matkul.ajax.reload();
            });

        $("#form-matkul").on("submit", function (e) {
            e.preventDefault();
            self.saveMatkul();
        });

        $("#table-matkul").on("click", "button.btn-edit", function () {
            var rowData = self.data.table_matkul
                .row($(this).closest("tr"))
                .data();
            self.editMatkul(rowData);
        });

        $("#table-matkul").on("click", "button.btn-delete", function () {
            var rowData = self.data.table_matkul
                .row($(this).closest("tr"))
                .data();
            self.confirmDeleteMatkul(rowData);
        });
    },

    /* ─────────────────────────────────────────
     * SIMPAN / UPDATE
     * ───────────────────────────────────────── */
    saveMatkul: function () {
        var self = this;

        var idMk = $("#id_mata_kuliah").val();
        var isEdit = Boolean(idMk);
        var idDosenVal = $("#id_dosen").val();

        var payload = {
            kode_mk: $("#kode_mk").val().trim().toUpperCase(),
            nama_mk: $("#nama_mk").val().trim(),
            sks: parseInt($("#sks").val(), 10),
            semester: parseInt($("#semester").val(), 10),
            id_dosen: idDosenVal ? parseInt(idDosenVal, 10) : null,
        };

        if (isEdit) {
            payload.is_active = $("#is_active_mk").is(":checked");
        }

        $.ajax({
            url: isEdit ? self.data.api_url + "/" + idMk : self.data.api_url,
            method: isEdit ? "PUT" : "POST",
            contentType: "application/json",
            headers: { Accept: "application/json" },
            data: JSON.stringify(payload),
            beforeSend: function () {
                $("#loading-save-matkul").show();
                $("#btn-save-matkul").prop("disabled", true);
            },
            success: function (response) {
                if (response.status === true) {
                    $.alert({
                        title: "Berhasil",
                        type: "green",
                        content: response.message || "Data berhasil disimpan.",
                    });
                    self.hideForm();
                    self.resetForm();
                    self.data.table_matkul.ajax.reload(null, false);
                } else {
                    $.alert({
                        title: "Gagal",
                        type: "red",
                        content: response.message || "Gagal menyimpan data.",
                    });
                }
            },
            error: function (xhr) {
                var msg = "Terjadi kesalahan pada server. Silakan coba lagi.";
                if (
                    xhr.status === 422 &&
                    xhr.responseJSON &&
                    xhr.responseJSON.errors
                ) {
                    var errors = Object.values(xhr.responseJSON.errors).flat();
                    msg = errors.join("<br>");
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                $.alert({ title: "Error", type: "red", content: msg });
            },
            complete: function () {
                $("#loading-save-matkul").hide();
                $("#btn-save-matkul").prop("disabled", false);
            },
        });
    },

    /* ─────────────────────────────────────────
     * EDIT
     * ───────────────────────────────────────── */
    editMatkul: function (row) {
        var self = this;

        self.resetForm();
        self.setFormMode("edit");

        $("#id_mata_kuliah").val(row.id_mata_kuliah || "");
        $("#kode_mk").val(row.kode_mk || "");
        $("#nama_mk").val(row.nama_mk || "");
        $("#sks")
            .val(String(row.sks || 2))
            .trigger("change");
        $("#semester")
            .val(String(row.semester || 1))
            .trigger("change");
        $("#id_dosen")
            .val(row.id_dosen ? String(row.id_dosen) : "")
            .trigger("change");

        var isAktif =
            row.is_active === true ||
            row.is_active === "t" ||
            row.is_active == 1;
        $("#is_active_mk").prop("checked", isAktif);

        self.showForm();
    },

    /* ─────────────────────────────────────────
     * DELETE
     * ───────────────────────────────────────── */
    confirmDeleteMatkul: function (row) {
        var self = this;
        var kode = self.esc(row.kode_mk);
        var nama = self.esc(row.nama_mk);

        $.confirm({
            title: "Konfirmasi Hapus",
            type: "red",
            content:
                "Apakah Anda yakin ingin menghapus mata kuliah berikut?<br><br>" +
                "<strong>" +
                kode +
                " - " +
                nama +
                "</strong>",
            buttons: {
                hapus: {
                    text: '<i class="fas fa-trash me-1"></i>Ya, Hapus',
                    btnClass: "btn-danger",
                    action: function () {
                        self.deleteMatkul(row.id_mata_kuliah);
                    },
                },
                batal: {
                    text: "Batal",
                    btnClass: "btn-secondary",
                },
            },
        });
    },

    deleteMatkul: function (idMk) {
        var self = this;

        $.ajax({
            url: self.data.api_url + "/" + idMk,
            method: "DELETE",
            headers: { Accept: "application/json" },
            success: function (response) {
                if (response.status === true) {
                    $.alert({
                        title: "Berhasil",
                        type: "green",
                        content: response.message || "Data berhasil dihapus.",
                    });
                    if ($("#id_mata_kuliah").val() == idMk) {
                        self.resetForm();
                        self.hideForm();
                    }
                    self.data.table_matkul.ajax.reload(null, false);
                } else {
                    $.alert({
                        title: "Gagal",
                        type: "red",
                        content: response.message || "Gagal menghapus data.",
                    });
                }
            },
            error: function (xhr) {
                var msg = "Terjadi kesalahan pada server saat menghapus data.";
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                $.alert({ title: "Error", type: "red", content: msg });
            },
        });
    },

    /* ─────────────────────────────────────────
     * HELPERS
     * ───────────────────────────────────────── */
    setFormMode: function (mode) {
        if (mode === "edit") {
            $("#form-title-matkul").html(
                '<i class="fas fa-edit me-2 text-warning"></i> Edit Mata Kuliah',
            );
            $("#edit-only-fields-matkul").show();
            $("#btn-save-matkul").html(
                '<span class="spinner-border spinner-border-sm me-2" id="loading-save-matkul" style="display:none;"></span>' +
                    '<i class="fas fa-save me-1"></i> Update Data',
            );
        } else {
            $("#form-title-matkul").html(
                '<i class="fas fa-plus-circle me-2 text-success"></i> Tambah Mata Kuliah',
            );
            $("#edit-only-fields-matkul").hide();
            $("#btn-save-matkul").html(
                '<span class="spinner-border spinner-border-sm me-2" id="loading-save-matkul" style="display:none;"></span>' +
                    '<i class="fas fa-save me-1"></i> Simpan Data',
            );
        }
    },

    resetForm: function () {
        $("#form-matkul")[0].reset();
        $("#id_mata_kuliah").val("");
        $("#sks").val("2").trigger("change");
        $("#semester").val("1").trigger("change");
        $("#id_dosen").val("").trigger("change");
        $("#is_active_mk").prop("checked", true);
        this.setFormMode("tambah");
    },
};

$(document).ready(function () {
    jQuery.page.init();
});
