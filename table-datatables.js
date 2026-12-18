
document.addEventListener('DOMContentLoaded', () => {
    const tables = document.querySelectorAll(
        '.app-main .table-responsive table'
    );

    if (typeof window.DataTable !== 'function') {
        tables.forEach((table) => {
            const error = document.createElement('p');
            error.className = 'table-error';
            error.textContent =
                'DataTables gagal dimuat. Periksa koneksi internet lalu muat ulang halaman.';
            table.closest('.table-responsive').before(error);
        });
        return;
    }

    tables.forEach((table) => {
        const columnCount = table.querySelectorAll('thead th').length;

        new window.DataTable(table, {
            autoWidth: false,
            lengthMenu: [10, 25, 50, 100],
            order: [],
            pageLength: 10,

            // Jangan sembunyikan kolom ke dalam dropdown.
            responsive: false,

            // Kolom nomor dibuat lebih kecil.
            columnDefs: [
                {
                    targets: 0,
                    width: '45px',
                    className: 'text-center'
                }
            ],

            language: {
                emptyTable: 'Tidak ada data tersedia.',
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                infoEmpty: 'Menampilkan 0 data',
                infoFiltered: '(disaring dari _MAX_ total data)',
                lengthMenu: '_MENU_',
                loadingRecords: 'Memuat data...',
                paginate: {
                    first: 'Pertama',
                    last: 'Terakhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                },
                processing: 'Memproses...',
                search: 'Cari:',
                zeroRecords: 'Data tidak ditemukan.'
            }
        });
    });
});
