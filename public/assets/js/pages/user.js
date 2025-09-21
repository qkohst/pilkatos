let table
let params = []

$(document).ready(function () {
    table = $('#table-data').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '/user',
            data: function (d) {
                d.filter_record = params
            },
        },
        columns: [
            {
                data: 'nama',
                name: 'nama',
            },
            {
                data: 'username',
                name: 'username',
            },
            {
                data: 'role_str',
                name: 'role_str',
            },
            {
                data: 'status_str',
                name: 'status_str',
            },
        ],
        order: [[0, 'asc']],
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
