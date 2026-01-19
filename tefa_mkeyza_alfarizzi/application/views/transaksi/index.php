            <!-- Begin Page Content -->
            <div class="container-fluid">

              <!-- Page Heading -->
              <h1 class="h3 mb-2 text-gray-800">Data Transaksi</h1>
              <p class="mb-4">Transaksi Berisi Data Seluruh Transaksi Dari Aplikasi Tefa Ini!!</p>

              <div class="row mb-3">
                <div class="col md-12">
                  <a href="<?= base_url(); ?>transaksi/tambah" class="btn btn-primary btn-icon-split">
                    <span class="icon text-white-50">
                      <i class="fas fa-plus"></i>
                    </span>
                    <span class="text">Data Add</span>
                  </a>
                </div>
              </div>
              <div class="card shadow mb-4">
                <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-primary">DataTables Transaksi</h6>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Kode Transaksi</th>
                          <th>Id User</th>
                          <th>Kode Produk</th>
                          <th>Nama Konsumen</th>
                          <th>Tanggal Transaksi</th>
                          <th>Jumlah Pesan</th>
                          <th>Harga</th>
                          <th>Total</th>
                          <th>Process</th>
                        </tr>
                      </thead>
                      <tfoot>
                        <tr>
                          <th>No</th>
                          <th>Kode Transaksi</th>
                          <th>Id User</th>
                          <th>Kode Produk</th>
                          <th>Nama Konsumen</th>
                          <th>Tanggal Transaksi</th>
                          <th>Jumlah Pesan</th>
                          <th>Harga</th>
                          <th>Total</th>
                          <th>Process</th>
                        </tr>
                      </tfoot>
                      <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($transaksi as $transaksi) : ?>
                          <tr>
                            <td><?= $i; ?></td>
                            <td><?= $transaksi['kode_transaksi']; ?></td>
                            <td><?= $transaksi['id_user']; ?></td>
                            <td><?= $transaksi['kode_produk']; ?></td>
                            <td><?= $transaksi['nama_konsumen']; ?></td>
                            <td><?= $transaksi['tgl_transaksi']; ?></td>
                            <td><?= $transaksi['jumlah_pesan']; ?></td>
                            <td><?= $transaksi['harga']; ?></td>
                            <td><?= $transaksi['total']; ?></td>
                            <td>
                              <a href="<?= base_url(); ?>transaksi/edit/<?= $transaksi['kode_produk']; ?>" class="btn btn-success btn-circle">
                                <i class="fas fa-edit"></i>
                              </a> |
                              <a href="<?= base_url(); ?>transaksi/hapus/<?= $transaksi['kode_produk']; ?>" class="btn btn-danger btn-circle" onclick="return confirm('Are You Sure...?')">
                                <i class="fas fa-trash"></i>
                              </a>
                            </td>
                          </tr>
                          <?php $i++; ?>
                        <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>





            </div>