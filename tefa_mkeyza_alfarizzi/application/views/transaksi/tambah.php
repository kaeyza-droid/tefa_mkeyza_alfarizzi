<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Tambah Transaksi</h1>

    <div class="row mb-3">
        <div class="col md-12">
            <a href="<?= base_url(); ?>transaksi" class="btn btn-warning btn-icon-split">
                <span class="icon text-white-50">
                    <i class="fas fa-arrow-left"></i>
                </span>
                <span class="text">Back</span>
            </a>
        </div>
    </div>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Update Data Tables Transaksi</h6>
        </div>
        <div class="card-body">
            <form action="" method="post" id="form_advanced_validation">
                <div class="mb-3">
                    <label for="kode_transaksi" class="form-label">Kode Transaksi</label>
                    <input type="text" name="kode_transaksi" id="kode_transaksi" class="form-control" required>
                    <small class="form-text text-danger"><?= form_error('kode_transaksi'); ?></small>
                </div>

                <div class="mb-3">
                    <label for="id_user" class="form-label">Id User</label>
                    <input type="text" name="id_user" id="id_user" class="form-control" required>
                    <small class="form-text text-danger"><?= form_error('id_user'); ?></small>
                </div>

                <div class="mb-3">
                    <label for="kode_produk" class="form-label">Kode Produk</label>
                    <input type="text" name="kode_produk" id="kode_produk" class="form-control" required>
                    <small class="form-text text-danger"><?= form_error('kode_produk'); ?></small>
                </div>

                <div class="mb-3">
                    <label for="nama_konsumen" class="form-label">Nama Konsumen</label>
                    <input type="text" name="nama_konsumen" id="nama_konsumen" class="form-control" required>
                    <small class="form-text text-danger"><?= form_error('nama_konsumen'); ?></small>
                </div>
                <div class="mb-3">
                    <label for="tgl_transaksi" class="form-label">Tanggal Transaksi</label>
                    <input type="text" name="tgl_transaksi" id="tgl_transaksi" class="form-control" required>
                    <small class="form-text text-danger"><?= form_error('tgl_transaksi'); ?></small>
                </div>
                <div class="mb-3">
                    <label for="jumlah_pesan" class="form-label">Jumlah Pesan</label>
                    <input type="text" name="jumlah_pesan" id="jumlah_pesan" class="form-control" required>
                    <small class="form-text text-danger"><?= form_error('jumlah_pesan'); ?></small>
                </div>
                <div class="mb-3">
                    <label for="harga" class="form-label">Harga</label>
                    <input type="text" name="harga" id="harga" class="form-control" required>
                    <small class="form-text text-danger"><?= form_error('harga'); ?></small>
                </div>
                <div class="mb-3">
                    <label for="total" class="form-label">Total</label>
                    <input type="text" name="total" id="total" class="form-control" required>
                    <small class="form-text text-danger"><?= form_error('total'); ?></small>
                </div>
                <div class="mb-3">
                    <button type="update" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>





</div>