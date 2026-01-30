<?php
include("sambungan.php");
include("check_session.php");

// Restrict: only ADMIN or PUSTAKAWAN can access laporan
if ($_SESSION['status'] == "PELAJAR") {
    echo "<script>alert('Akses ditolak: hanya ADMIN/PUSTAKAWAN dibenarkan'); window.location='utama.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Pilihan Laporan</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="form.css">   <!-- standardized form design -->
  <link rel="stylesheet" href="button.css"> <!-- standardized button design -->
</head>
<body>
  <div class="form-box">
    <div class="form-header">✿ Pilihan Jenis Laporan ✿</div>

    <form action="laporan_cetak.php" method="post">
      <label for="pilihan">Jenis Laporan</label>
      <select id="pilihan" name="pilihan" required>
        <option value="1">Senarai Semua Pinjaman Aktif</option>
        <option value="2">Pinjaman Mengikut Pelajar</option>
        <option value="3">Pinjaman Mengikut Buku</option>
        <option value="4">Senarai Denda Belum Dibayar</option>
        <option value="5">Denda Mengikut Pelajar</option>
      </select>

      <!-- Pilihan Pelajar -->
      <label for="pelajar_id">Pilih Pelajar</label>
      <select id="pelajar_id" name="pelajar_id">
        <?php
          $sql = "SELECT pelajar_id, nama_pertama, nama_akhir FROM pelajar ORDER BY pelajar_id";
          $data = mysqli_query($sambungan, $sql);
          while ($pelajar = mysqli_fetch_array($data)) {
            echo "<option value='$pelajar[pelajar_id]'>$pelajar[nama_pertama] $pelajar[nama_akhir]</option>";
          }
        ?>
      </select>

      <!-- Pilihan Buku -->
      <label for="buku_id">Pilih Buku</label>
      <select id="buku_id" name="buku_id">
        <?php
          $sql = "SELECT buku_id, tajuk FROM buku ORDER BY buku_id";
          $data = mysqli_query($sambungan, $sql);
          while ($buku = mysqli_fetch_array($data)) {
            echo "<option value='$buku[buku_id]'>$buku[tajuk]</option>";
          }
        ?>
      </select>

      <button class="papar" type="submit">Papar</button>
    </form>
  </div>
</body>
</html>