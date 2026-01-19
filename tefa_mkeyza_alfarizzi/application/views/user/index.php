            <!-- Begin Page Content -->
            <div class="container-fluid">

              <!-- Page Heading -->
              <h1 class="h3 mb-2 text-gray-800">Data Master User</h1>
              <p class="mb-4">Master Data user Berisi Data Seluruh Pengguna Dari Aplikasi Tefa Ini!!</p>

              <div class="row mb-3">
                <div class="col md-12">
                  <a href="<?= base_url(); ?>user/tambah" class="btn btn-primary btn-icon-split">
                    <span class="icon text-white-50">
                      <i class="fas fa-plus"></i>
                    </span>
                    <span class="text">Data Add</span>
                  </a>
                </div>
              </div>
              <div class="card shadow mb-4">
                <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-primary">DataTables user</h6>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Nama user</th>
                          <th>Username</th>
                          <th>Password</th>
                          <th>Level</th>
                          <th>Process</th>
                        </tr>
                      </thead>
                      <tfoot>
                        <tr>
                          <th>No</th>
                          <th>Nama user</th>
                          <th>Username</th>
                          <th>Password</th>
                          <th>Level</th>
                          <th>Process</th>
                        </tr>
                      </tfoot>
                      <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($user as $user) : ?>
                          <tr>
                            <td><?= $i; ?></td>
                            <td><?= $user['nama_user']; ?></td>
                            <td><?= $user['username']; ?></td>
                            <td><?= $user['password']; ?></td>
                            <td><?= $user['level']; ?></td>
                            <td>
                              <a href="<?= base_url(); ?>user/edit/<?= $user['id_user']; ?>" class="btn btn-success btn-circle">
                                <i class="fas fa-edit"></i>
                              </a> |
                              <a href="<?= base_url(); ?>user/hapus/<?= $user['id_user']; ?>" class="btn btn-danger btn-circle" onclick="return confirm('Are You Sure...?')">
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