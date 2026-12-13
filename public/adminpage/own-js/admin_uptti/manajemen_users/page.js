jQuery.page = {
    data: {
        table_users: null,
        filter_role: $("#filter-role"),
        api_url: "/api/users",
    },

    init: function () {
        var self = this;
        self.initSelect2();
        self.initTables();
        self.setEvents();
    },

    /* ─────────────────────────────────────────
     * INISIALISASI SELECT2
     * ───────────────────────────────────────── */
    initSelect2: function () {
        if ($.fn.select2) {
            $("#filter-role").select2({
                placeholder: "-- Semua Role --",
                allowClear: true,
                minimumResultsForSearch: Infinity,
            });

            $("#role").select2({
                minimumResultsForSearch: Infinity,
            });
        }
    },

    /* ─────────────────────────────────────────
     * HELPER ESCAPE HTML & TOGGLE FORM
     * ───────────────────────────────────────── */
    esc: function (val) {
        if (val === null || val === undefined || val === "") return "-";
        return $("<div>").text(val).html();
    },

    showForm: function () {
        $("#pencarian-users").removeClass("show").hide();
        $("#form-collapse-users").addClass("show").slideDown(200);
    },

    hideForm: function () {
        $("#form-collapse-users").removeClass("show").slideUp(200);
        $("#pencarian-users").addClass("show").show();
    },

    /* ─────────────────────────────────────────
     * DATATABLE
     * ───────────────────────────────────────── */
    initTables: function () {
        var self = this;

        self.data.table_users = $("#table-users").DataTable({
            ajax: {
                url: self.data.api_url,
                type: "GET",
                headers: { Accept: "application/json" },
                data: function (d) {
                    d.role = self.data.filter_role.val();
                    d.search = $("#cari-users").val();
                },
                dataSrc: function (json) {
                    if (!json || json.status !== true) return [];
                    return json.data || [];
                },
                error: function (xhr) {
                    console.error("Error load API users:", xhr.responseText);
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
                    data: "nim_nidn",
                    className: "text-center align-middle fw-bold text-gray-800",
                    render: function (data) {
                        return self.esc(data);
                    },
                },
                {
                    data: "nama_lengkap",
                    className: "text-start align-middle",
                    render: function (data, type, row) {
                        return (
                            '<span class="fw-bold text-gray-800">' +
                            self.esc(data) +
                            "</span>" +
                            '<span class="text-muted ms-2 fs-8">(' +
                            self.esc(row.email) +
                            ")</span>"
                        );
                    },
                },
                {
                    data: "role",
                    searchable: false,
                    className: "text-center align-middle",
                    render: function (data) {
                        var badges = {
                            admin: "badge-danger",
                            dosen: "badge-primary",
                            mahasiswa: "badge-success",
                        };
                        var cls = badges[data] || "badge-secondary";
                        return (
                            '<span class="badge ' +
                            cls +
                            ' text-uppercase px-3 py-2 fs-8">' +
                            self.esc(data) +
                            "</span>"
                        );
                    },
                },
                {
                    data: "device_id",
                    searchable: false,
                    className: "text-center align-middle",
                    render: function (data) {
                        if (!data) return '<span class="text-muted">-</span>';
                        return (
                            '<span class="badge badge-light-warning text-warning fw-bold px-2 py-1 fs-8" title="' +
                            self.esc(data) +
                            '">' +
                            self.esc(String(data).substring(0, 12)) +
                            "...</span>"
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
                            '<button type="button" title="Edit Pengguna" class="btn btn-icon btn-sm btn-warning btn-edit me-1" style="width:30px;height:30px;">' +
                            '<i class="fas fa-edit fs-8"></i>' +
                            "</button>" +
                            '<button type="button" title="Hapus Pengguna" class="btn btn-icon btn-sm btn-danger btn-delete" style="width:30px;height:30px;">' +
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

        $("#btn-toggle-form-users").on("click", function () {
            self.resetForm();
            self.setFormMode("tambah");
            self.showForm();
        });

        $("#btn-cancel-users").on("click", function () {
            self.resetForm();
            self.hideForm();
        });

        self.data.filter_role.on("change", function () {
            self.data.table_users.ajax.reload();
        });

        $("#btn-cari-users").on("click", function () {
            self.data.table_users.ajax.reload();
        });

        $("#cari-users")
            .on("keyup", function () {
                if (this.value === "") self.data.table_users.ajax.reload();
            })
            .on("keypress", function (e) {
                if (e.which === 13) self.data.table_users.ajax.reload();
            });

        $("#form-users").on("submit", function (e) {
            e.preventDefault();
            self.saveUser();
        });

        $("#table-users").on("click", "button.btn-edit", function () {
            var rowData = self.data.table_users
                .row($(this).closest("tr"))
                .data();
            self.editUser(rowData);
        });

        $("#table-users").on("click", "button.btn-delete", function () {
            var rowData = self.data.table_users
                .row($(this).closest("tr"))
                .data();
            self.confirmDeleteUser(rowData);
        });
    },

    /* ─────────────────────────────────────────
     * SIMPAN / UPDATE
     * ───────────────────────────────────────── */
    saveUser: function () {
        var self = this;

        var idUser = $("#id_user").val();
        var isEdit = Boolean(idUser);

        var payload = {
            nim_nidn: $("#nim_nidn").val().trim(),
            nama_lengkap: $("#nama_lengkap").val().trim(),
            email: $("#email").val().trim(),
            role: $("#role").val(),
        };

        var passwordVal = $("#password").val();
        if (passwordVal !== "") {
            payload.password = passwordVal;
        }

        if (isEdit) {
            payload.is_active = $("#is_active").is(":checked");
            payload.reset_device = $("#reset_device").is(":checked");
        }

        $.ajax({
            url: isEdit ? self.data.api_url + "/" + idUser : self.data.api_url,
            method: isEdit ? "PUT" : "POST",
            contentType: "application/json",
            headers: { Accept: "application/json" },
            data: JSON.stringify(payload),
            beforeSend: function () {
                $("#loading-save-users").show();
                $("#btn-save-users").prop("disabled", true);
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
                    self.data.table_users.ajax.reload(null, false);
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
                $("#loading-save-users").hide();
                $("#btn-save-users").prop("disabled", false);
            },
        });
    },

    /* ─────────────────────────────────────────
     * EDIT
     * ───────────────────────────────────────── */
    editUser: function (row) {
        var self = this;

        self.resetForm();
        self.setFormMode("edit");

        $("#id_user").val(row.id_user || "");
        $("#nim_nidn").val(row.nim_nidn || "");
        $("#nama_lengkap").val(row.nama_lengkap || "");
        $("#email").val(row.email || "");
        $("#role")
            .val(row.role || "mahasiswa")
            .trigger("change");

        var isAktif =
            row.is_active === true ||
            row.is_active === "t" ||
            row.is_active == 1;
        $("#is_active").prop("checked", isAktif);
        $("#reset_device").prop("checked", false);

        self.showForm();
    },

    /* ─────────────────────────────────────────
     * DELETE
     * ───────────────────────────────────────── */
    confirmDeleteUser: function (row) {
        var self = this;
        var nim = self.esc(row.nim_nidn);
        var nama = self.esc(row.nama_lengkap);

        $.confirm({
            title: "Konfirmasi Hapus",
            type: "red",
            content:
                "Apakah Anda yakin ingin menghapus pengguna berikut?<br><br>" +
                "<strong>" +
                nim +
                " - " +
                nama +
                "</strong>",
            buttons: {
                hapus: {
                    text: '<i class="fas fa-trash me-1"></i>Ya, Hapus',
                    btnClass: "btn-danger",
                    action: function () {
                        self.deleteUser(row.id_user);
                    },
                },
                batal: {
                    text: "Batal",
                    btnClass: "btn-secondary",
                },
            },
        });
    },

    deleteUser: function (idUser) {
        var self = this;

        $.ajax({
            url: self.data.api_url + "/" + idUser,
            method: "DELETE",
            headers: { Accept: "application/json" },
            success: function (response) {
                if (response.status === true) {
                    $.alert({
                        title: "Berhasil",
                        type: "green",
                        content: response.message || "Data berhasil dihapus.",
                    });
                    if ($("#id_user").val() == idUser) {
                        self.resetForm();
                        self.hideForm();
                    }
                    self.data.table_users.ajax.reload(null, false);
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
            $("#form-title-users").html(
                '<i class="fas fa-edit me-2 text-warning"></i> Edit Pengguna',
            );
            $("#password").prop("required", false);
            $("#label-password").html(
                'Password Baru <small class="text-muted">(Opsional)</small>',
            );
            $("#hint-password").show();
            $("#edit-only-fields").show();
            $("#btn-save-users").html(
                '<span class="spinner-border spinner-border-sm me-2" id="loading-save-users" style="display:none;"></span>' +
                    '<i class="fas fa-save me-1"></i> Update Data',
            );
        } else {
            $("#form-title-users").html(
                '<i class="fas fa-plus-circle me-2 text-success"></i> Tambah Pengguna',
            );
            $("#password").prop("required", true);
            $("#label-password").html(
                'Password <span class="text-danger">*</span>',
            );
            $("#hint-password").hide();
            $("#edit-only-fields").hide();
            $("#btn-save-users").html(
                '<span class="spinner-border spinner-border-sm me-2" id="loading-save-users" style="display:none;"></span>' +
                    '<i class="fas fa-save me-1"></i> Simpan Data',
            );
        }
    },

    resetForm: function () {
        $("#form-users")[0].reset();
        $("#id_user").val("");
        $("#role").val("mahasiswa").trigger("change");
        $("#is_active").prop("checked", true);
        $("#reset_device").prop("checked", false);
        this.setFormMode("tambah");
    },
};

$(document).ready(function () {
    jQuery.page.init();
});
