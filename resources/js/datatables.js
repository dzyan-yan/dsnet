document.addEventListener('DOMContentLoaded', function () {

    if (typeof DataTable === 'undefined') {
        console.error('DataTables belum berhasil dimuat.');
        return;
    }


    document
        .querySelectorAll('table.data-table')
        .forEach(function (table) {

            // Jangan inisialisasi dua kali
            if (table.classList.contains('dataTable')) {
                return;
            }


            new DataTable(table, {

                pageLength: 10,

                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, 'Semua']
                ],

                ordering: true,

                searching: true,

                paging: true,

                info: true,

                autoWidth: false,

                order: [],


                language: {

                    search: 'Cari:',

                    searchPlaceholder:
                        'Ketik untuk mencari...',

                    lengthMenu:
                        'Tampilkan _MENU_ data',

                    info:
                        'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',

                    infoEmpty:
                        'Menampilkan 0 sampai 0 dari 0 data',

                    infoFiltered:
                        '(difilter dari _MAX_ total data)',

                    zeroRecords:
                        'Data tidak ditemukan',

                    emptyTable:
                        'Belum ada data',

                    paginate: {
                        first: 'Awal',
                        last: 'Akhir',
                        next: '›',
                        previous: '‹'
                    }

                }

            });

        });

});