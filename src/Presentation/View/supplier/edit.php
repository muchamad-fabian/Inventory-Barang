<?php
$title = 'Edit Suplier';
$active = 'suppliers';
require __DIR__ . '/../layouts/header.php';
?>
<?php require __DIR__ . '/../layouts/flash.php'; ?>

<?php if (!$supplier): ?>
  <div class="alert alert-danger">Maaf Data Ini Tidak Tersedia</div>
<?php else: ?>
<div class="row ml-5">
  <div class="col-md-10 col-sm-12 col-xs-12">
    <h2><center>Pengeditan Data</center></h2>
    <form method="post" action="index.php?r=suppliers-edit&id=<?= (int) $supplier['id'] ?>">
      <div class="row">
        <div class="col"><input type="text" class="form-control" name="nama" value="<?= htmlspecialchars((string) $supplier['nama']) ?>" required></div>
        <div class="col"><input type="text" class="form-control" name="telepon" value="<?= htmlspecialchars((string) $supplier['telepon']) ?>" required></div>
      </div>
      <div class="row mt-4">
        <div class="col"><input type="text" class="form-control" name="alamat" value="<?= htmlspecialchars((string) $supplier['alamat']) ?>" required></div>
      </div>
      <div class="row mt-5 ml-5"><div class="col-md-10 col-sm-12 col-xs-12 ml-5"><button type="submit" class="btn btn-info btn-lg btn-block">Update</button></div></div>
    </form>
  </div>
</div>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
