<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Update Master Transaksi</h1>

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
                    <input type="text" name="kode_transaksi" id="kode_transaksi" class="form-control" value="<?= $transaksi['kode_transaksi']; ?>" required>
                    <small class="form-text text-danger"><?= form_error('kode_transaksi'); ?></small>
                </div>

                <div class="form-group">
                    <label for="id_user" class="form-label">Id User</label>
                    <select name="id_user" id="id_user" class="form-control show-tick ms select2">
                        <option value=""><--PILIH--></option>
                        <?php foreach ($user as $user) : ?>
                            <option value="<?= $user['id_user']; ?>">
                                <?= $user['id_user']; ?>| <?= $user['nama_user']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="form-text text-danger"><?= form_error('id_user'); ?></small>
                </div>

                <div class="form-group">
                    <label for="kode_produk" class="form-label">Kode produk</label>
                    <select name="kode_produk" id="kode_produk" class="form-control show-tick ms select2">
                        <option value=""><--PILIH--></option>
                        <?php foreach ($master_produk as $master_produk) : ?>
                            <option value="<?= $master_produk['kode_produk']; ?>">
                                <?= $master_produk['kode_produk']; ?>| <?= $master_produk['nama_produk']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="form-text text-danger"><?= form_error('kode_produk'); ?></small>
                </div>

                <div class="mb-3">
                    <label for="nama_konsumen" class="form-label">Nama Konsumen</label>
                    <input type="text" name="nama_konsumen" id="nama_konsumen" class="form-control" value="<?= $transaksi['nama_konsumen']; ?>" required>
                    <small class="form-text text-danger"><?= form_error('nama_konsumen'); ?></small>
                </div>

                <div class="mb-3">
                    <label for="tgl_transaksi" class="form-label">Tanggal Transaksi</label>
                    <input type="date" name="tgl_transaksi" id="tgl_transaksi" class="form-control" value="<?= $transaksi['tgl_transaksi']; ?>" required>
                    <small class="form-text text-danger"><?= form_error('tgl_transaksi'); ?></small>
                </div>

                <div class="mb-3">
                    <label for="jumlah_pesan" class="form-label">Jumlah pesan</label>
                    <input type="text" name="jumlah_pesan" id="jumlah_pesan" class="form-control" value="<?= $transaksi['jumlah_pesan']; ?>" required>
                    <small class="form-text text-danger"><?= form_error('jumlah_pesan'); ?></small>
                </div>
                <div class="mb-3">
                    <label for="harga" class="form-label">Harga Transaksi</label>
                    <input type="text" name="harga" id="harga" class="form-control" value="<?= $transaksi['harga']; ?>" required>
                    <small class="form-text text-danger"><?= form_error('harga'); ?></small>
                </div>
                <div class="mb-3">
                    <label for="total" class="form-label">Total transaksi</label>
                    <input type="text" name="total" id="total" class="form-control" value="<?= $transaksi['total']; ?>" required>
                    <small class="form-text text-danger"><?= form_error('total'); ?></small>
                </div>

                <div class="mb-3">
                    <button type="update" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>





</div>