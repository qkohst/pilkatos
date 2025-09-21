let table
let params = []

$(document).ready(function () {
    table = $('#table-data').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '/kandidat',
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
                data: 'nomor_urut',
                name: 'nomor_urut',
            },
            {
                data: 'nama',
                name: 'nama',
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

// SAVE DATA
$('#btn-save').click(function (e) {
    e.preventDefault()
    let isValid = checkValidateForm('form-add')
    if (isValid == true) {
        let form = $('#form-add')
        let nomor_urut = form.find('input[name=nomor_urut]').val()
        let foto = form.find('input[name=foto]')[0].files[0]
        let nama_paslon = form.find('input[name=nama_paslon]').val()
        let visi = form.find('textarea[name=visi]').val()
        let misi = form.find('textarea[name=misi]').val()

        if (nama_paslon.length > 255) {
            invalidMessage(
                form.find('input[name=nama_paslon]'),
                'Nama lengkap maximal 255 karakter'
            )
            return false
        }

        let payload_data = new FormData()
        payload_data.append('nomor_urut', nomor_urut)
        payload_data.append('foto', foto)
        payload_data.append('nama_paslon', nama_paslon)
        payload_data.append('visi', visi)
        payload_data.append('misi', misi)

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
                    url: '/kandidat',
                    data: payload_data,
                    processData: false,
                    contentType: false,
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
        url: '/kandidat/' + dataID,
        dataType: 'json',
        success: function (data, jqXHR) {
            let form = $('#form-edit')
            form.find('input[name=kandidat_id]').val(data.kandidat_id)
            form.find('input[name=nomor_urut]').val(data.nomor_urut)
            form.find('input[name=nama_paslon]').val(data.nama_paslon)
            form.find('textarea[name=visi]').val(data.visi)
            form.find('textarea[name=misi]').val(data.misi)
            form.find('[name=label-foto]').text(data.foto)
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
        let kandidat_id = form.find('input[name=kandidat_id]').val()
        let nomor_urut = form.find('input[name=nomor_urut]').val()
        let foto = form.find('input[name=foto]')[0].files[0]
        let nama_paslon = form.find('input[name=nama_paslon]').val()
        let visi = form.find('textarea[name=visi]').val()
        let misi = form.find('textarea[name=misi]').val()

        if (nama_paslon.length > 255) {
            invalidMessage(
                form.find('input[name=nama_paslon]'),
                'Nama lengkap maximal 255 karakter'
            )
            return false
        }

        let payload_data = new FormData()
        payload_data.append('_method', 'PUT')
        payload_data.append('nomor_urut', nomor_urut)
        if (foto) {
            payload_data.append('foto', foto)
        }
        payload_data.append('nama_paslon', nama_paslon)
        payload_data.append('visi', visi)
        payload_data.append('misi', misi)

        console.log(payload_data)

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
                    type: 'POST',
                    url: '/kandidat/' + kandidat_id,
                    data: payload_data,
                    processData: false,
                    contentType: false,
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
                url: '/kandidat/' + dataID,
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
