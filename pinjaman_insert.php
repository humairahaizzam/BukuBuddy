<?php 
include("sambungan.php"); 
include("check_session.php"); 

// Restrict: only ADMIN or PUSTAKAWAN can insert pinjaman
if ($_SESSION['status'] == "PELAJAR") {
    echo "<script>alert('Akses ditolak: hanya ADMIN/PUSTAKAWAN dibenarkan'); window.location='utama.php';</script>";
    exit();
}

// Fetch Pelajar IDs
$pelajarList = mysqli_query($sambungan, "SELECT pelajar_id FROM pelajar ORDER BY pelajar_id");

// Fetch Staff IDs
$staffList = mysqli_query($sambungan, "SELECT staff_id FROM staff ORDER BY staff_id");

// Fetch Buku (only ADA books can be borrowed)
$bukuList = mysqli_query($sambungan, "SELECT buku_id, tajuk, kategori FROM buku WHERE status_buku='ADA' ORDER BY buku_id");

if (isset($_POST['insert'])) {
    $pelajar_id    = $_POST['pelajar_id'];
    $staff_id      = $_POST['staff_id'];
    $buku_id       = $_POST['buku_id'];
    $tarikh_pinjam = $_POST['tarikh_pinjam'];
    $tarikh_jangka = $_POST['tarikh_jangka'];

    // Step 1: Find category of selected book
    $sql_cat = "SELECT kategori FROM buku WHERE buku_id='$buku_id'";
    $result_cat = mysqli_query($sambungan, $sql_cat);
    $row_cat = mysqli_fetch_assoc($result_cat);
    $kategori = $row_cat['kategori'];

    // Step 2: Map category to prefix digit
    $prefix = 1;
    switch ($kategori) {
        case 'CERITA DONGENG':     $prefix = 1; break;
        case 'NOVEL REMAJA':       $prefix = 2; break;
        case 'ILMU PENGETAHUAN':   $prefix = 3; break;
        case 'SEJARAH':            $prefix = 4; break;
        case 'AGAMA':              $prefix = 5; break;
    }

    // Step 3: Find last pinjaman_id for this category
    $sql_id = "SELECT MAX(pinjaman_id) AS last_id FROM pinjaman WHERE pinjaman_id LIKE '$prefix%'";
    $result_id = mysqli_query($sambungan, $sql_id);
    $row_id = mysqli_fetch_assoc($result_id);
    $last_id = $row_id['last_id'];

    if ($last_id) {
        $new_id = $last_id + 1; // continue sequence
    } else {
        $new_id = $prefix * 1000 + 1; // e.g. 1001, 2001, etc.
    }

    // Step 4: Insert pinjaman record
    $sql = "INSERT INTO pinjaman (pinjaman_id, buku_id, staff_id, pelajar_id, tarikh_pinjam, tarikh_jangka, status_pinjaman)
            VALUES ('$new_id', '$buku_id', '$staff_id', '$pelajar_id', '$tarikh_pinjam', '$tarikh_jangka', 'AKTIF')";
    $result = mysqli_query($sambungan, $sql);

    if ($result) {
        // Update book status
        mysqli_query($sambungan, "UPDATE buku SET status_buku='DIPINJAM' WHERE buku_id='$buku_id'");
        echo "<script>alert('Pinjaman berjaya ditambah dengan ID $new_id!'); window.location='pinjaman_senarai.php';</script>";
    } else {
        echo "<script>alert('Pinjaman gagal ditambah!'); window.location='pinjaman_insert.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Tambah Pinjaman</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="form.css">
</head>
<body>
  <div class="form-box">
    <div class="form-header"> Tambah Pinjaman </div>
    <form action="pinjaman_insert.php" method="post">

      <!-- Pelajar ID dropdown -->
      <label for="pelajar_id">ID Pelajar</label>
      <select id="pelajar_id" name="pelajar_id" required>
        <option value="">-- Pilih Pelajar --</option>
        <?php while($row = mysqli_fetch_assoc($pelajarList)) { ?>
          <option value="<?php echo $row['pelajar_id']; ?>">
            <?php echo $row['pelajar_id']; ?>
          </option>
        <?php } ?>
      </select>

      <!-- Staff ID dropdown -->
      <label for="staff_id">ID Staff</label>
      <select id="staff_id" name="staff_id" required>
        <option value="">-- Pilih Staff --</option>
        <?php while($row = mysqli_fetch_assoc($staffList)) { ?>
          <option value="<?php echo $row['staff_id']; ?>">
            <?php echo $row['staff_id']; ?>
          </option>
        <?php } ?>
      </select>

      <!-- Buku ID dropdown -->
      <label for="buku_id">ID Buku</label>
      <select id="buku_id" name="buku_id" required>
        <option value="">-- Pilih Buku (ADA sahaja) --</option>
        <?php while($row = mysqli_fetch_assoc($bukuList)) { ?>
          <option value="<?php echo $row['buku_id']; ?>">
            <?php echo $row['buku_id']." - ".$row['tajuk']; ?>
          </option>
        <?php } ?>
      </select>

      <label for="tarikh_pinjam">Tarikh Pinjam</label>
      <input type="date" id="tarikh_pinjam" name="tarikh_pinjam" required>

      <label for="tarikh_jangka">Tarikh Jangka Pulang</label>
      <input type="date" id="tarikh_jangka" name="tarikh_jangka" required>

      <!-- Status is fixed to AKTIF -->
      <p style="margin-top:10px; font-weight:bold; color:green;">
        Status pinjaman: AKTIF
      </p>

      <button type="submit" name="insert">Tambah</button>
    </form>
  </div>
</body>
</html>