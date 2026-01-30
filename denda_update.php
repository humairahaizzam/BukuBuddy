<?php
include("sambungan.php");
include("check_session.php");

// Only ADMIN/PUSTAKAWAN can update denda
if ($_SESSION['status'] == "PELAJAR") {
    echo "<script>alert('Akses ditolak: hanya ADMIN/PUSTAKAWAN dibenarkan'); window.location='utama.php';</script>";
    exit();
}

// Fetch all denda records that are BELUM BAYAR
$dendaList = mysqli_query($sambungan, "
    SELECT denda_id, pinjaman_id, pelajar_id, jumlah_denda, status_bayaran 
    FROM denda
    WHERE status_bayaran='BELUM BAYAR'
");

if (isset($_POST['update'])) {
    $denda_id    = $_POST['denda_id'];
    $tarikh_bayar = $_POST['tarikh_bayar']; // manual input from staff

    // If staff didn’t enter a date, default to today
    if (empty($tarikh_bayar)) {
        $tarikh_bayar = date("Y-m-d");
    }

    $sql = "UPDATE denda 
            SET status_bayaran='SUDAH BAYAR', tarikh_bayar='$tarikh_bayar' 
            WHERE denda_id='$denda_id'";
    $result = mysqli_query($sambungan, $sql);

    if ($result) {
        echo "<script>alert('Denda ID $denda_id berjaya dikemaskini sebagai SUDAH BAYAR pada $tarikh_bayar!'); window.location='denda_senarai.php';</script>";
    } else {
        echo "<script>alert('Denda gagal dikemaskini!'); window.location='denda_update.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Kemaskini Denda</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="form.css">
  <script>
    function confirmUpdate() {
      return confirm("Adakah anda pasti mahu tandakan denda ini sebagai SUDAH BAYAR?");
    }
  </script>
</head>
<body>
  <div class="form-box">
    <div class="form-header"> Kemaskini Denda </div>
    <form action="denda_update.php" method="post" onsubmit="return confirmUpdate();">

      <!-- Denda ID dropdown -->
      <label for="denda_id">ID Denda</label>
      <select id="denda_id" name="denda_id" required>
        <option value="">-- Pilih Denda BELUM BAYAR --</option>
        <?php while($row = mysqli_fetch_assoc($dendaList)) { ?>
          <option value="<?php echo $row['denda_id']; ?>">
            <?php echo $row['denda_id']." (Pinjaman ".$row['pinjaman_id']." - Pelajar ".$row['pelajar_id']." - RM".number_format($row['jumlah_denda'],2).")"; ?>
          </option>
        <?php } ?>
      </select>

      <!-- Manual Tarikh Bayar -->
      <label for="tarikh_bayar">Tarikh Bayar</label>
      <input type="date" id="tarikh_bayar" name="tarikh_bayar">

      <button type="submit" name="update"> SUDAH BAYAR </button>
    </form>
  </div>
</body>
</html>