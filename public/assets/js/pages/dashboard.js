$(document).ready(function () {
    $('.loading-container-1').fadeIn(100)
    getRekapData()
})

// setiap interval 30 detik lakukan getRekapData

function getRekapData() {
    $.ajax({
        type: 'GET',
        url: '/dashboard/rekap',
        dataType: 'json',
        success: function (result, jqXHR) {
            let data = result.data
            // REKAP PEMILIH
            Circles.create({
                id: 'circles-1',
                radius: 45,
                value: data.pemilih.sudah_memilih,
                maxValue: data.pemilih.total,
                width: 7,
                text: data.pemilih.sudah_memilih,
                colors: ['#f1f1f1', '#2BB930'],
                duration: 400,
                wrpClass: 'circles-wrp',
                textClass: 'circles-text',
                styleWrapper: true,
                styleText: true,
            })

            Circles.create({
                id: 'circles-2',
                radius: 45,
                value: data.pemilih.belum_memilih,
                maxValue: data.pemilih.total,
                width: 7,
                text: data.pemilih.belum_memilih,
                colors: ['#f1f1f1', '#F25961'],
                duration: 400,
                wrpClass: 'circles-wrp',
                textClass: 'circles-text',
                styleWrapper: true,
                styleText: true,
            })

            Circles.create({
                id: 'circles-3',
                radius: 45,
                value: data.pemilih.total,
                maxValue: data.pemilih.total,
                width: 7,
                text: data.pemilih.total,
                colors: ['#f1f1f1', '#1572e8'],
                duration: 400,
                wrpClass: 'circles-wrp',
                textClass: 'circles-text',
                styleWrapper: true,
                styleText: true,
            })
            // END REKAP PEMILIH

            // SET PEROLEHAN SUARA
            data.perolehan_suara.forEach(function (item) {
                $(`.total-suara-${item.id}`).text(item.value)
            })
            // END SET PEROLEHAN SUARA

            $('.last-update').text(data.last_update)

            $('.loading-container-1').fadeOut(100)
        },
        error: function (data, jqXHR) {
            $('.loading-container-1').fadeOut(100)
            alert(jqXHR.status)
        },
    })

    // setiap interval 15 detik lakukan getRekapData
    if (typeof window.rekapInterval === 'undefined') {
        window.rekapInterval = setInterval(getRekapData, 15000)
    }
}
