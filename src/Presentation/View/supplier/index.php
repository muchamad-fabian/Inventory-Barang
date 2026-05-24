<?php
$title = 'Data Suplier';
$active = 'suppliers';
require __DIR__ . '/../layouts/header.php';
?>
<?php require __DIR__ . '/../layouts/flash.php'; ?>

<form method="post" action="index.php?r=suppliers-create">
  <div class="row">
    <div class="col-md-1"></div>
    <div class="col-md-4"><p><b>Nama Suplier:</b></p><input class="form-control" type="text" name="nama" placeholder="Nama Suplier..." required></div>
    <div class="col-md-3"><p><b>Telepon:</b></p><input class="form-control" type="text" name="telepon" placeholder="No Telepon..." required></div>
    <div class="col-md-4"><p><b>Alamat:</b></p><input class="form-control" type="text" name="alamat" placeholder="Alamat..." required></div>
  </div>

  <div class="row mt-3 mb-5">
    <div class="col-md-1"></div>
    <div class="col-md-10"><button type="submit" class="btn btn-primary btn-lg btn-block">Kirim</button></div>
  </div>
</form>

<div class="card shadow ml-4 mr-4">
  <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Data Suplier</h6></div>

  <div class="col-md-12 col-sm-12 col-xs-12 mt-5">
    <div class="table-responsive service">
      <table class="table table-bordered table-hover mt-3 text-nowrap css-serial">
        <thead>
          <tr><th>No</th><th>Nama Suplier</th><th>Telepon</th><th>Alamat</th><th>Opsi</th></tr>
        </thead>
        <tbody>
        <?php foreach ($suppliers as $row): ?>
          <tr>
            <th scope="row"><?= (int) $row['id'] ?></th>
            <td><?= htmlspecialchars((string) $row['nama']) ?></td>
            <td><?= htmlspecialchars((string) $row['telepon']) ?></td>
            <td><?= htmlspecialchars((string) $row['alamat']) ?></td>
            <td>
              <a href="index.php?r=suppliers-edit&id=<?= (int) $row['id'] ?>" class="btn btn-success">Edit</a>
              <a href="index.php?r=suppliers-delete&id=<?= (int) $row['id'] ?>" class="btn btn-danger">Hapus</a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>

      <?php if (count($suppliers) === 0): ?>
        <div class="alert alert-danger">Data Anda Masih Kosong</div>
      <?php endif; ?>

      <nav aria-label="Page navigation example">
        <ul class="pagination">
          <?php for ($x = 1; $x <= $pages; $x++): ?>
            <li class="page-item"><a class="page-link" href="index.php?r=suppliers&page=<?= $x ?>"><?= $x ?></a></li>
          <?php endfor; ?>
        </ul>
      </nav>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
