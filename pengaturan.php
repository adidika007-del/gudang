<?php
require_once "auth.php";
requirePageAccess();
$pageTitle = 'Pengaturan Sistem';
include "layout/header.php";
?>
<div class="card">
    <div class="card-header"><h2 class="card-title">Informasi Aplikasi</h2></div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Nama Aplikasi</dt><dd class="col-sm-9">Admin Gudang</dd>
            <dt class="col-sm-3">Versi</dt><dd class="col-sm-9">1.0</dd>
            <dt class="col-sm-3">Database</dt><dd class="col-sm-9">db_gudang</dd>
        </dl>
    </div>
</div>
<?php include "layout/footer.php"; ?>