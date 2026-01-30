<?php
include("sambungan.php");
include("check_session.php");

// Restrict: only ADMIN or PUSTAKAWAN can update pinjaman
if ($_SESSION['status'] == "PELAJAR") {
    echo "<script>alert('Akses ditolak: hanya ADMIN/PUSTAKAWAN dibenarkan'); window.location='utama.php';</script>";
    exit();
}

// Fetch Pinjaman IDs (only active loans)
$pinjamanList = mysqli_query($sambungan, "
    SELECT pinjaman_id, buku_id, pelajar_id 
    FROM pinjaman 
    WHERE status_pinjaman='AKTIF' 
    ORDER BY pinjaman_id
");

if (isset($_POST['update'])) {
    $pinjaman_id   = $_POST['pinjaman_id'];
    $tarikh_pulang = $_POST['tarikh_pulang'];

    // Update pinjaman record: set tarikh_pulang + status_pinjaman = DIPULANG
    $sql = "UPDATE pinjaman 
            SET tarikh_pulang='$tarikh_pulang', status_pinjaman='DIPULANG' 
            WHERE pinjaman_id='$pinjaman_id'";
    $result = mysqli_query($sambungan, $sql);

    if ($result) {
        // Update book status back to ADA
        mysqli_query($sambungan, "
            UPDATE buku 
            SET status_buku='ADA' 
            WHERE buku_id=(SELECT buku_id FROM pinjaman WHERE pinjaman_id='$pinjaman_id')
        ");

        echo "<script>alert('Pinjaman ID $pinjaman_id berjaya dikemaskini!'); window.location='pinjaman_senarai.php';</script>";
    } else {
        echo "<script>alert('Pinjaman gagal dikemaskini!'); window.location='pinjaman_update.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Kemaskini Pinjaman</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="form.css">
</head>
<body>
  <div class="form-box">
    <div class="form-header"> Kemaskini Pinjaman </div>
    <form action="pinjaman_update.php" method="post">

      <!-- Pinjaman ID dropdown -->
      <label for="pinjaman_id">ID Pinjaman</label>
      <select id="pinjaman_id" name="pinjaman_id" required>
        <option value="">-- Pilih Pinjaman AKTIF --</option>
        <?php while($row = mysqli_fetch_assoc($pinjamanList)) { ?>
          <option value="<?php echo $row['pinjaman_id']; ?>">
            <?php echo $row['pinjaman_id']." (Buku ".$row['buku_id']." - Pelajar ".$row['pelajar_id'].")"; ?>
          </option>
        <?php } ?>
      </select>

      <label for="tarikh_pulang">Tarikh Pulang</label>
      <input type="date" id="tarikh_pulang" name="tarikh_pulang" required>

      <!-- Status is fixed to DIPULANG -->
      <p style="margin-top:10px; font-weight:bold; color:blue;">
        Status pinjaman: DIPULANG
      </p>

      <button type="submit" name="update">Kemaskini</button>
    </form>
  </div>
</body>
</html>