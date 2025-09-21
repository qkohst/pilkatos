// SAVE DATA
$('#btn-save').click(function (e) {
    e.preventDefault()
    let isValid = checkValidateForm('form-add')
    if (isValid == true) {
        let form = $('#form-add')
        let nama_sekolah = form.find('input[name=nama_sekolah]').val()
        let logo = form.find('input[name=logo]')[0].files[0]
        let periode = form.find('input[name=periode]').val()
        let waktu_pemilihan_mulai = form.find('input[name=waktu_pemilihan_mulai]').val()
        let waktu_pemilihan_selesai = form.find('input[name=waktu_pemilihan_selesai]').val()

        if (nama_sekolah.length > 100) {
            invalidMessage(
                form.find('input[name=nama_sekolah]'),
                'Nama Sekolah maximal 100 karakter'
            )
            return false
        }
        if (periode.length > 10) {
            invalidMessage(form.find('textarea[name=periode]'), 'Periode maximal 10 karakter')
            return false
        }

        const waktuMulai = new Date(waktu_pemilihan_mulai)
        const waktuSelesai = new Date(waktu_pemilihan_selesai)

        if (waktuSelesai <= waktuMulai) {
            invalidMessage(
                form.find('input[name=waktu_pemilihan_selesai]'),
                'Waktu selesai harus lebih besar dari waktu mulai'
            )
            return false
        }

        let payload_data = new FormData()
        payload_data.append('nama_sekolah', nama_sekolah)
        if (logo) {
            payload_data.append('logo', logo)
        }
        payload_data.append('periode', periode)
        payload_data.append('waktu_pemilihan_mulai', waktu_pemilihan_mulai)
        payload_data.append('waktu_pemilihan_selesai', waktu_pemilihan_selesai)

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
                    url: '/setting-global',
                    data: payload_data,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function (data, jqXHR) {
                        $('.loading-container-1').fadeOut(100)
                        if (data.status == 'success') {
                            sweetAlert('', data.message, 'success')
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

// RESET DATA
$(document).on('click', '.btn-reset-data', function (e) {
    e.preventDefault()
    Swal.fire({
        title: 'Apakah anda yakin ?',
        text: 'Semua data guru, siswa, user, dan pemilihan akan dihapus dari database secara permanen',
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
                url: '/setting-global/reset_data',
                dataType: 'json',
                success: function (data, jqXHR) {
                    $('.loading-container-1').fadeOut(100)
                    if (data.status == 'success') {
                        sweetAlert('', data.message, 'success')
                    } else {
                        sweetAlert('', data.message, 'error')
                    }
                },
                error: function (data, jqXHR) {
                    sweetAlert('', data.responseJSON.message, 'error')
                },
            })
        }
    })
})
