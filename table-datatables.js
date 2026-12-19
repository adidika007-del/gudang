document.addEventListener('DOMContentLoaded', () => {
    const tables = document.querySelectorAll('.table-responsive table');

    if (typeof window.DataTable !== 'function') {
        console.error('DataTables gagal dimuat.');
        return;
    }

    tables.forEach((table) => {
        const theadRow = table.querySelector('thead tr');
        if (!theadRow) return;

        const firstTh = theadRow.firstElementChild;
        const hasNoCol = firstTh && firstTh.textContent.trim().toLowerCase() === 'no';

        // Sisipkan kolom "No" otomatis di pojok kiri jika belum ada
        if (!hasNoCol) {
            const thNo = document.createElement('th');
            thNo.textContent = 'No';
            theadRow.insertBefore(thNo, theadRow.firstChild);

            table.querySelectorAll('tbody tr').forEach((tr, idx) => {
                if (tr.children.length === 1 && tr.children[0].hasAttribute('colspan')) {
                    const colspan = parseInt(tr.children[0].getAttribute('colspan') || '1', 10);
                    tr.children[0].setAttribute('colspan', String(colspan + 1));
                    return;
                }
                const tdNo = document.createElement('td');
                tdNo.textContent = String(idx + 1);
                tr.insertBefore(tdNo, tr.firstChild);
            });
        }

        const totalCols = theadRow.querySelectorAll('th').length;
        const otherCols = [];
        for (let i = 1; i < totalCols; i++) {
            otherCols.push(i);
        }

        const isMarketingTable = table.classList.contains('marketing-table');
        const isReportTable = table.classList.contains('report-table');
        const isTransactionTable = table.classList.contains('transaction-table');
        const marketingMobileQuery = isMarketingTable
            ? window.matchMedia('(max-width: 767px)')
            : null;
        const reportMobileQuery = isReportTable
            ? window.matchMedia('(max-width: 767px)')
            : null;
        const transactionMobileQuery = isTransactionTable
            ? window.matchMedia('(max-width: 767px)')
            : null;
        const updateMarketingDetailColumns = () => {
            if (!marketingMobileQuery) return;
            theadRow.querySelectorAll('th').forEach((th, index) => {
                th.classList.toggle('none', index > 1 && marketingMobileQuery.matches);
            });
        };
        updateMarketingDetailColumns();
        const updateReportDetailColumns = () => {
            if (!reportMobileQuery) return;
            theadRow.querySelectorAll('th').forEach((th, index) => {
                const showOnMobile = index === 0 || index === 1 || index === 3;
                th.classList.toggle('all', reportMobileQuery.matches && showOnMobile);
                th.classList.toggle('none', reportMobileQuery.matches && !showOnMobile);
            });
        };
        updateReportDetailColumns();
        const updateTransactionDetailColumns = () => {
            if (!transactionMobileQuery) return;
            theadRow.querySelectorAll('th').forEach((th, index) => {
                const showOnMobile = index === 0 || index === 2 || index === 4;
                th.classList.toggle('all', transactionMobileQuery.matches && showOnMobile);
                th.classList.toggle('none', transactionMobileQuery.matches && !showOnMobile);
            });
        };
        updateTransactionDetailColumns();

        const options = {
            autoWidth: false,
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            pagingType: 'simple_numbers',
            order: [[0, 'asc']],
            responsive: {
                details: {
                    type: 'inline',
                    target: isMarketingTable ? 'td.dtr-control' : 'tr'
                }
            },
            columnDefs: [
                {
                    targets: 0,
                    orderable: true,
                    searchable: false,
                    width: '52px',
                    className: 'text-start'
                },
                {
                    targets: otherCols,
                    orderable: false,
                    className: 'text-start'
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
        };

        if (table.classList.contains('js-export-table')) {
            options.layout = {
                topStart: [
                    'pageLength',
                    {
                        buttons: [
                            {
                                extend: 'excelHtml5',
                                text: 'Ekspor Excel',
                                title: 'Laporan Gudang',
                                filename: 'laporan-gudang'
                            },
                            {
                                extend: 'pdfHtml5',
                                text: 'Ekspor PDF',
                                title: 'Laporan Gudang',
                                filename: 'laporan-gudang',
                                orientation: 'landscape',
                                pageSize: 'A4'
                            }
                        ]
                    }
                ],
                topEnd: 'search',
                bottomStart: 'info',
                bottomEnd: 'paging'
            };
        }

        const dt = new window.DataTable(table, options);

        if (marketingMobileQuery) {
            marketingMobileQuery.addEventListener('change', () => {
                updateMarketingDetailColumns();
                dt.responsive.rebuild();
                dt.responsive.recalc();
            });
        }

        if (reportMobileQuery) {
            reportMobileQuery.addEventListener('change', () => {
                updateReportDetailColumns();
                dt.responsive.rebuild();
                dt.responsive.recalc();
            });
        }

        if (transactionMobileQuery) {
            transactionMobileQuery.addEventListener('change', () => {
                updateTransactionDetailColumns();
                dt.responsive.rebuild();
                dt.responsive.recalc();
            });
        }

        const applyLeftAlign = () => {
            const wrapper = table.closest('.dt-container') || table;
            wrapper.querySelectorAll('th, td, .dt-column-header, .dt-column-title').forEach((el) => {
                el.style.setProperty('text-align', 'left', 'important');
                if (el.classList.contains('dt-column-header') || el.classList.contains('dt-column-title')) {
                    el.style.setProperty('justify-content', 'flex-start', 'important');
                }
            });
        };

        const decorateCells = () => {
            const keywordsOk = ['tersedia', 'aman', 'selesai', 'masuk', 'lunas', 'aktif', 'ok'];
            const keywordsWarn = ['menipis', 'proses', 'pending', 'menunggu', 'sebagian'];
            const keywordsBad = ['habis', 'kosong', 'batal', 'ditolak', 'keluar', 'expired'];

            table.querySelectorAll('tbody tr').forEach((tr) => {
                tr.querySelectorAll('td').forEach((td, colIdx) => {
                    if (colIdx === 0 || td.querySelector('a, button, input, select, .tbl-badge')) return;
                    const text = td.textContent.trim().toLowerCase();
                    if (!text || text.length > 24) return;

                    let variant = null;
                    if (keywordsOk.some((k) => text === k || text.includes(k))) variant = 'ok';
                    else if (keywordsWarn.some((k) => text === k || text.includes(k))) variant = 'warn';
                    else if (keywordsBad.some((k) => text === k || text.includes(k))) variant = 'bad';

                    if (variant) {
                        const span = document.createElement('span');
                        span.className = `tbl-badge tbl-badge--${variant}`;
                        span.textContent = td.textContent.trim();
                        td.textContent = '';
                        td.appendChild(span);
                    }
                });
            });
        };

        const renumber = () => {
            const info = dt.page.info();
            const isDesc = dt.order()[0] && dt.order()[0][1] === 'desc';
            const rows = dt.rows({ search: 'applied', order: 'applied' }).nodes();
            const totalFiltered = rows.length;

            rows.each((tr, idx) => {
                const cell = tr.querySelector('td:first-child');
                if (!cell) return;
                cell.textContent = isDesc
                    ? String(totalFiltered - idx)
                    : String(info.start + idx + 1);
            });

            applyLeftAlign();
            decorateCells();
        };

        dt.on('order.dt search.dt draw.dt init.dt', renumber);
        renumber();
    });
});
