<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

  <link rel="stylesheet" href="<?= base_url(); ?>assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= base_url(); ?>assets/css/bootstrap.css">

  <link rel="icon" href="<?= base_url(); ?>assets/img/dkv.png">

  <title><?= $judul; ?></title>
</head>

<body onload="window.print(); layout=landscape">
  <div class="container">
    <div class="row">
      <div class="col">
        <center>
          <img src="assets/img/logo.png" alt="" width="100px" height="100px">
          <h3>CETAK LAPORAN TRANSAKSI</h3>
          <h2>TEACHING FACTORY DKV</h2>
          <hr>
        </center>
      </div>
    </div>
  </div>
  <div class="card shadow mb-4">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>No</th>
              <th>Kode Transaksi</th>
              <th>Nama User</th>
              <th>Nama Produk</th>
              <th>Nama Konsumen</th>
              <th>Tanggal Transaksi</th>
              <th>Jumlah Transaksi</th>
              <th>Harga</th>
              <th>Total Harga</th>
            </tr>
          </thead>
          <tbody>
            <?php $i = 1; ?>
            <?php foreach ($cetak as $cetak) : ?>
              <tr>
                <td><?= $i; ?></td>
                <td><?= $cetak['kode_transaksi']; ?></td>
                <td><?= $cetak['nama_user']; ?></td>
                <td><?= $cetak['nama_produk']; ?></td>
                <td><?= $cetak['nama_konsumen']; ?></td>
                <td><?= $cetak['tgl_transaksi']; ?></td>
                <td><?= $cetak['jumlah_pesan']; ?></td>
                <td>Rp. <?= $cetak['harga']; ?></td>
                <td>Rp. <?= $cetak['total']; ?></td>
              </tr>
              <?php $i++; ?>
            <?php endforeach; ?>
          </tbody>
        </table>

        <pre>
                Jambi, <?= date('l, d-m-y'); ?> <br>
                Mengetahui, 

                <?= $cetak['nama_user']; ?>
              </pre>
      </div>
    </div>
  </div>
</body>

</html>