let table
let params = []

$(document).ready(function () {
    table = $('#table-data').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '/siswa',
            data: function (d) {
                d.filter_record = params
            },
        },
        columns: [
            {
                data: 'action',
                name: 'action',
            },
            {
                data: 'nisn',
                name: 'nisn',
            },
            {
                data: 'nama',
                name: 'nama',
            },
            {
                data: 'kelas',
                name: 'kelas',
            },
        ],
        columnDefs: [
            {
                targets: [0],
                orderable: false,
                searchable: false,
                className: 'w-col-action',
            },
        ],
        order: [[1, 'asc']],
        fixedColumns: {
            left: 1,
        },
        deferRender: true,
        language: {
            sEmptyTable: 'Tidak ada data yang tersedia dalam tabel',
            sInfo: 'Menampilkan _START_ hingga _END_ dari _TOTAL_ data',
            sInfoEmpty: 'Menampilkan 0 hingga 0 dari 0 data',
            sInfoFiltered: '(disaring dari total _MAX_ data)',
            sInfoPostFix: '',
            sInfoThousands: '.',
            sLengthMenu: 'Tampilkan _MENU_ data',
            sLoadingRecords: 'Memuat...',
            sProcessing: 'Sedang memproses...',
            sSearch: 'Cari:',
            sZeroRecords: 'Data tidak ditemukan',
            oPaginate: {
                sFirst: 'Pertama',
                sLast: 'Terakhir',
                sNext: 'Selanjutnya',
                sPrevious: 'Sebelumnya',
            },
        },
    })
})

// FILTER
$('#form-filter').submit(function (e) {
    e.preventDefault()
    params = $('#form-filter').serialize()
    table.ajax.reload()
})

$('#btn-reset').click(function (e) {
    e.preventDefault()
    resetForm('form-filter')
    params = $('#form-filter').serialize()
    table.ajax.reload()
})

$('#nisn').focus(function () {
    if ($(this).val() == '<AUTO GENERATE>') {
        $(this).val('')
    }
})

$('#nisn').focusout(function () {
    if ($(this).val() == '') {
        $(this).val('<AUTO GENERATE>')
    }
})

// SAVE DATA
$('#btn-save').click(function (e) {
    e.preventDefault()
    let isValid = checkValidateForm('form-add')
    if (isValid == true) {
        let form = $('#form-add')
        let nisn = form.find('input[name=nisn]').val()
        let nama_lengkap = form.find('input[name=nama_lengkap]').val()
        let kelas = form.find('input[name=kelas]').val()

        if (nisn != '<AUTO GENERATE>' && nisn.length > 7) {
            invalidMessage(form.find('input[name=nisn]'), 'nisn maximal 7 karakter')
            return false
        }
        if (nama_lengkap.length > 100) {
            invalidMessage(
                form.find('input[name=nama_lengkap]'),
                'Nama lengkap maximal 100 karakter'
            )
            return false
        }
        if (kelas.length > 100) {
            invalidMessage(form.find('input[name=kelas]'), 'Kelas maximal 100 karakter')
            return false
        }

        Swal.fire({
            title: 'Apakah anda yakin ?',
            text: 'Simpan data',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'OK',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.value) {
                $('.loading-container-1').fadeIn(100)
                $.ajax({
                    type: 'POST',
                    url: '/siswa',
                    data: {
                        nisn: nisn,
                        nama_lengkap: nama_lengkap,
                        kelas: kelas,
                    },
                    dataType: 'json',
                    success: function (data, jqXHR) {
                        $('.loading-container-1').fadeOut(100)
                        if (data.status == 'success') {
                            sweetAlert('', data.message, 'success')
                            $('#modalAddData').modal('hide')
                            table.ajax.reload()
                        } else {
                            sweetAlert('', data.message, 'error')
                        }
                    },
                    error: function (data, jqXHR) {
                        $('.loading-container-1').fadeOut(100)
                        sweetAlert('', data.responseJSON.message, 'error')
                    },
                })
            }
        })
    }
})

// EDIT DATA
$(document).on('click', '.btn-edit', function (e) {
    e.preventDefault()
    let dataID = $(this).data('id')
    $('.loading-container-1').fadeIn(100)
    $.ajax({
        type: 'GET',
        url: '/siswa/' + dataID,
        dataType: 'json',
        success: function (data, jqXHR) {
            let form = $('#form-edit')
            form.find('input[name=siswa_id]').val(data.siswa_id)
            form.find('input[name=nisn]').val(data.nisn)
            form.find('input[name=nama_lengkap]').val(data.nama_lengkap)
            form.find('input[name=kelas]').val(data.kelas)
            $('.loading-container-1').fadeOut(100)
        },
        error: function (data, jqXHR) {
            $('.loading-container-1').fadeOut(100)
            alert(jqXHR.status)
        },
    })
})

$('#btn-update').click(function (e) {
    e.preventDefault()
    let isValid = checkValidateForm('form-edit')
    if (isValid == true) {
        let form = $('#form-edit')
        let siswa_id = form.find('input[name=siswa_id]').val()
        let nama_lengkap = form.find('input[name=nama_lengkap]').val()
        let kelas = form.find('input[name=kelas]').val()

        if (nama_lengkap.length > 100) {
            invalidMessage(
                form.find('input[name=nama_lengkap]'),
                'Nama lengkap maximal 100 karakter'
            )
            return false
        }
        if (kelas.length > 100) {
            invalidMessage(form.find('input[name=kelas]'), 'Kelas maximal 100 karakter')
            return false
        }

        Swal.fire({
            title: 'Apakah anda yakin ?',
            text: 'Simpan perubahan data',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'OK',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.value) {
                $('.loading-container-1').fadeIn(100)
                $.ajax({
                    type: 'PUT',
                    url: '/siswa/' + siswa_id,
                    data: {
                        nama_lengkap: nama_lengkap,
                        kelas: kelas,
                    },
                    dataType: 'json',
                    success: function (data, jqXHR) {
                        $('.loading-container-1').fadeOut(100)
                        if (data.status == 'success') {
                            sweetAlert('', data.message, 'success')
                            $('#modalEditData').modal('hide')
                            table.ajax.reload()
                        } else {
                            sweetAlert('', data.message, 'error')
                        }
                    },
                    error: function (data, jqXHR) {
                        $('.loading-container-1').fadeOut(100)
                        sweetAlert('', data.responseJSON.message, 'error')
                    },
                })
            }
        })
    }
})

// DELETE DATA
$(document).on('click', '.btn-delete', function (e) {
    e.preventDefault()
    let dataID = $(this).data('id')
    Swal.fire({
        title: 'Apakah anda yakin ?',
        text: 'Hapus data secara permanen',
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'OK',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.value) {
            $('.loading-container-1').fadeIn(100)
            $.ajax({
                type: 'DELETE',
                url: '/siswa/' + dataID,
                dataType: 'json',
                success: function (data, jqXHR) {
                    $('.loading-container-1').fadeOut(100)
                    if (data.status == 'success') {
                        sweetAlert('', data.message, 'success')
                        table.ajax.reload()
                    } else {
                        sweetAlert('', data.message, 'error')
                        table.ajax.reload()
                    }
                },
                error: function (data, jqXHR) {
                    sweetAlert('', data.responseJSON.message, 'error')
                },
            })
        }
    })
})

// DOWNLOAD FROMAT IMPORT
$('#btn-dowload-format').click(function (e) {
    e.preventDefault()
    window.open(baseUrl + '/siswa/import', '_blank')
})

// UPLOAD DATA
$('#btn-upload').click(function (e) {
    e.preventDefault()
    let isValid = checkValidateForm('form-import')
    if (isValid == true) {
        let file_import = $('[name=file_import]')[0].files[0]
        let payload_data = new FormData()
        payload_data.append('file_import', file_import)

        Swal.fire({
            title: 'Apakah anda yakin ?',
            text: 'Import data',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'OK',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.value) {
                $('.loading-container-1').fadeIn(100)
                $.ajax({
                    type: 'POST',
                    url: '/siswa/import',
                    data: payload_data,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function (data, jqXHR) {
                        $('.loading-container-1').fadeOut(100)
                        if (data.status == 'success') {
                            sweetAlert('', data.message, 'success')
                            $('#modalImportData').modal('hide')
                            table.ajax.reload()
                        } else {
                            sweetAlert('', data.message, 'error')
                            $('#modalImportData').modal('hide')
                        }
                    },
                    error: function (data, jqXHR) {
                        $('.loading-container-1').fadeOut(100)
                        $('#modalImportData').modal('hide')
                        sweetAlert('', data.responseJSON.message, 'error')
                    },
                })
            }
        })
    }
})

// HAPUS FILE YANG DIPILIH KETIKA POP UP DITUTUP
$('#modalImportData').on('hidden.bs.modal', function () {
    $('#file_import').val('')
    $('.file_import-invalid-message').remove()
})
