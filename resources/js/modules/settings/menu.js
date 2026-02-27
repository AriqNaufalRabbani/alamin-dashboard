import { aimValidateForm, aimShowLoading, aimHideLoading, aimToast } from '../../main';

$(document).ready(function () {
    loadData();

    $('#OpenAddModal').on('click', function () {
        $.ajax({
            type: "GET",
            url: "/settings/menu/addModal",
            data: {},
            beforeSend: function () {
                $('#ajax-loading-overlay').addClass("show");
            },
            success: function (response) {
                $("#AddModal").html(response);
                // $("#AddModal").modal("show");

                let modalElement = document.getElementById('AddModal');
                let modal = new bootstrap.Modal(modalElement, {
                    backdrop: 'static',
                    keyboard: false
                });

                modal.show();
            },
            error: function (response) {
                Swal.fire({
                    title: "Error !!",
                    text: response.responseJSON.message,
                    icon: "error"
                });
            },
            complete: function () {
                console.log("LOADING HIDE");
                $('#ajax-loading-overlay').removeClass("show");
            }
        });
    })
})


$(document).on('submit', '#AddModal #FormAddMenu', function (e) {
    e.preventDefault();

    let form = this;

    if (!aimValidateForm(form)) return;

    $.ajax({
        url: '/api/menu/store',
        type: 'POST',
        data: $(this).serialize(),

        beforeSend: function () {
            aimShowLoading(form);       // ← aktifkan
        },
        success: function (res) {
            aimHideLoading(form, 'success');
            aimToast('success',
                'Tersimpan', 'Data berhasil disimpan.');
        },
        error: function (xhr) {
            aimHideLoading(form, 'error');
            aimToast('error',
                'Gagal',
                xhr.responseJSON?.message
                ?? 'Terjadi kesalahan.');
        }
    });
});

function loadData() {
    let menuTable;

    if ($.fn.DataTable.isDataTable('#menuTable')) {
        menuTable.ajax.reload();
    }

    menuTable = $('#menuTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '/settings/menu/loadData',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', searchable: false, className: 'text-center', },
            { data: 'name', name: 'name' },
            { data: 'level', name: 'level' },
            { data: 'url', name: 'url' },
            { data: 'sort', name: 'sort' },
            { data: 'status', name: 'status' },
            { data: 'action', orderable: false, searchable: false }
        ]
    });
}