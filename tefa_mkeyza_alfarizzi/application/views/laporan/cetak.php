<div class="container">
    <div class="row mt-2">
        <div class="col-md-12">
            <h1>Data Laporan Tefa DKV</h1>
            <hr>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col-md-12">
            <a href="<?= base_url(); ?>laporan/cetak" class="btn btn-primary">PRINT</a>
            <br>
        </div>
    </div> 
    <div class="row mt-2">
        <div class="col-md-12">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                          <td>Kode Transaksi</td>
                          <td>Id User</td>
                          <td>Kode Produk</td>
                          <td>Nama Konsumen</td>
                          <td>Tanggal Transaksi</td>
                          <td>Jumlah Pesan</td>
                          <td>Harga</td>
                          <td>Total</td>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php foreach ($transaksi as $transaksi) : ?>
                        <tr>
                            <td><?= $transaksi['kode_transaksi']; ?></td>
                            <td><?= $transaksi['id_user']; ?></td>
                            <td><?= $transaksi['kode_produk']; ?></td>
                            <td><?= $transaksi['nama_konsumen']; ?></td>
                            <td><?= $transaksi['tgl_transaksi']; ?></td>
                            <td><?= $transaksi['jumlah_pesan']; ?></td>
                            <td><?= $transaksi['harga']; ?></td>
                            <td><?= $transaksi['total']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col-md-12">
            <pre>
                Mengetahui,
                Kepala Teaching Factory DKV


                M Keyza Alfarizzi, S.Kom M.Kom
            </pre>
        </div>
    </div>
    <!-- end container -->
    <!-- jangan dihapus -->
 </div>