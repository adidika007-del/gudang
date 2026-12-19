</div>
        </div>
    </main>
    <footer class="app-footer">
        <div class="company-contact">
            <address class="company-address">V9JV+J63, Karangtolo, Lerep, Kec. Ungaran Bar., Kabupaten Semarang, Jawa Tengah 50519</address>
            <a class="company-phone" href="tel:085876076839">085876076839</a>
        </div>
        <span class="float-end d-none d-sm-inline">Admin</span>
    </footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/browser/overlayscrollbars.browser.es6.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js"></script>
<script src="adminlte/js/adminlte.min.js"></script>
<?php if ($useDataTables) { ?>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.7/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.7/js/responsive.bootstrap5.min.js"></script>
    <?php if ($useDataTablesExport) { ?>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
        <script src="https://cdn.datatables.net/buttons/3.2.5/js/dataTables.buttons.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/3.2.5/js/buttons.bootstrap5.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/3.2.5/js/buttons.html5.min.js"></script>
    <?php } ?>
    <script src="table-datatables.js?v=14"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        if (!window.jQuery || !jQuery.fn || !jQuery.fn.DataTable) return;

        jQuery('table.dataTable').each(function () {
            const dt = jQuery(this).DataTable();
            const total = dt.columns().count();
            for (let i = 1; i < total; i++) {
                dt.column(i).orderable(false);
            }
            dt.order([0, 'asc']).draw();
        });
    });
    </script>
<?php } ?>
</body>
</html>