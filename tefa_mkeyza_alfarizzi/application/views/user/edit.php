<!-- Begin Page Content -->
<div class="container-fluid">

  <!-- Page Heading -->
  <h1 class="h3 mb-2 text-gray-800">Update Master User</h1>

  <div class="row mb-3">
    <div class="col md-12">
      <a href="<?= base_url(); ?>user" class="btn btn-warning btn-icon-split">
        <span class="icon text-white-50">
          <i class="fas fa-arrow-left"></i>
        </span>
        <span class="text">Back</span>
      </a>
    </div>
  </div>
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Update Data Tables User</h6>
    </div>
    <div class="card-body">
      <form action="" method="post" id="form_advanced_validation">

        <div class="mb-3">
          <label for="nama_user" class="form-label">Nama User</label>
          <input type="text" name="nama_user" id="nama_user" class="form-control" required value="<?= $user['nama_user']; ?>">
          <small class="form-text text-danger"><?= form_error('nama_user'); ?></small>
        </div>

        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input type="text" name="username" id="username" class="form-control" required value="<?= $user['username']; ?>">
          <small class="form-text text-danger"><?= form_error('username'); ?></small>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" name="password" id="password" class="form-control" required value="<?= $user['password']; ?>">
          <small class="form-text text-danger"><?= form_error('password'); ?></small>
        </div>

        <div class="mb-3">
          <label for="level" class="form-label">Level</label>
          <input type="text" name="level" id="level" class="form-control" required value="<?= $user['level']; ?>">
          <small class="form-text text-danger"><?= form_error('level'); ?></small>
        </div>
        <div class="mb-3">
          <button type="update" class="btn btn-success">
            <i class="fa fa-check"></i>
            Update</button>
        </div>
      </form>
    </div>
  </div>





</div>