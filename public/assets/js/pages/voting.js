// LIHAT VISI MISI
$(document).on('click', '.btn-visi-misi', function (e) {
    e.preventDefault()
    let classnya = $(this).data('class')
    let nama = $(this).data('nama')
    let visi = $(this).data('visi')
    let misi = $(this).data('misi')
    $('.loading-container-1').fadeIn(100)
    $('.modal-header')
        .removeClass('bg-success')
        .removeClass('bg-warning')
        .removeClass('bg-secondary')
        .addClass('bg-' + classnya)
    $('.alert-class')
        .removeClass('alert-success')
        .removeClass('alert-warning')
        .removeClass('alert-secondary')
        .addClass('alert-' + classnya)
    let form = $('#modalVisiMisi')
    form.find('.nama-paslon').text(nama)
    form.find('.visi').text(visi)
    form.find('.misi').text(misi)
    $('.loading-container-1').fadeOut(100)
})

// DELETE DATA
$(document).on('click', '.btn-pilih-kandidat', function (e) {
    e.preventDefault()
    let dataID = $(this).data('id')
    Swal.fire({
        title: 'Apakah anda yakin ?',
        text: 'Pilihan akan dikirim dan tidak dapat dirubah',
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
                url: '/voting',
                data: {
                    kandidat_id: dataID,
                },
                dataType: 'json',
                success: function (data, jqXHR) {
                    $('.loading-container-1').fadeOut(100)
                    if (data.status == 'success') {
                        sweetAlert('Terimakasih', data.message, 'success')
                        setTimeout(function () {
                            location.reload()
                        }, 5000)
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
