<?php
include("sambungan.php");
include("check_session.php");

// Restrict: only ADMIN or PUSTAKAWAN can delete pinjaman
if ($_SESSION['status'] != "ADMIN" && $_SESSION['status'] != "PUSTAKAWAN") {
    echo "<script>alert('Akses ditolak: hanya ADMIN/PUSTAKAWAN dibenarkan'); window.location='utama.php';</script>";
    exit();
}

// Fetch all pinjaman records
$pinjamanList = mysqli_query($sambungan, "
    SELECT pinjaman_id, buku_id, pelajar_id, staff_id, status_pinjaman 
    FROM pinjaman 
    ORDER BY pinjaman_id
");

if (isset($_POST['delete'])) {
    $pinjaman_id = $_POST['pinjaman_id'];

    // Step 1: Find the book linked to this pinjaman
    $sql_buku = "SELECT buku_id FROM pinjaman WHERE pinjaman_id='$pinjaman_id'";
    $result_buku = mysqli_query($sambungan, $sql_buku);
    $row_buku = mysqli_fetch_assoc($result_buku);
    $buku_id = $row_buku['buku_id'];

    // Step 2: Delete pinjaman record
    $sql = "DELETE FROM pinjaman WHERE pinjaman_id='$pinjaman_id'";
    $result = mysqli_query($sambungan, $sql);

    if ($result) {
        // Step 3: Reset book status to ADA
        mysqli_query($sambungan, "UPDATE buku SET status_buku='ADA' WHERE buku_id='$buku_id'");

        echo "<script>alert('Pinjaman ID $pinjaman_id berjaya dipadam!'); window.location='pinjaman_senarai.php';</script>";
    } else {
        echo "<script>alert('Pinjaman gagal dipadam!'); window.location='pinjaman_delete.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Padam Pinjaman</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="form.css">
  <script>
    function confirmDelete() {
      return confirm("Adakah anda pasti mahu padam pinjaman ini?");
    }
  </script>
</head>
<body>
  <div class="form-box">
    <div class="form-header"> Padam Pinjaman </div>
    <form action="pinjaman_delete.php" method="post" onsubmit="return confirmDelete();">

      <!-- Pinjaman ID dropdown -->
      <label for="pinjaman_id">ID Pinjaman</label>
      <select id="pinjaman_id" name="pinjaman_id" required>
        <option value="">-- Pilih Pinjaman (Semua) --</option>
        <?php while($row = mysqli_fetch_assoc($pinjamanList)) { ?>
          <option value="<?php echo $row['pinjaman_id']; ?>">
            <?php echo $row['pinjaman_id']." (Buku ".$row['buku_id']." - Pelajar ".$row['pelajar_id']." - ".$row['status_pinjaman'].")"; ?>
          </option>
        <?php } ?>
      </select>

      <button type="submit" name="delete" style="background-color:red; color:white;">Padam</button>
    </form>
  </div>
</body>
</html>