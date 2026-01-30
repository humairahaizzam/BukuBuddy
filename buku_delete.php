<?php 
include("sambungan.php"); 
include("check_session.php"); 

// Step 1: Get all Buku IDs for dropdown
$bukuList = mysqli_query($sambungan, "SELECT buku_id, tajuk, status_buku FROM buku ORDER BY buku_id");

$buku = null;
if (isset($_POST['search'])) {
    $id = $_POST['buku_id'];
    $sql = "SELECT * FROM buku WHERE buku_id='$id'";
    $result = mysqli_query($sambungan, $sql);
    $buku = mysqli_fetch_assoc($result);
}

if (isset($_POST['delete'])) {
    $id = $_POST['buku_id'];

    // Check status first
    $check_sql = "SELECT status_buku FROM buku WHERE buku_id='$id'";
    $check_result = mysqli_query($sambungan, $check_sql);
    $row = mysqli_fetch_assoc($check_result);

    if ($row && $row['status_buku'] == "DIPINJAM") {
        // Block deletion if still borrowed
        echo "<script>alert('Buku ini masih DIPINJAM dan tidak boleh dipadam!'); window.location='buku_delete.php';</script>";
    } else {
        // Extra check: has this book ever been borrowed?
        $check_pinjaman = mysqli_query($sambungan, "SELECT COUNT(*) AS total FROM pinjaman WHERE buku_id='$id'");
        $pinjaman_row = mysqli_fetch_assoc($check_pinjaman);

        if ($pinjaman_row['total'] > 0) {
            // Book has history in pinjaman → block deletion
            echo "<script>alert('Buku ini mempunyai rekod pinjaman dan tidak boleh dipadam!'); window.location='buku_delete.php';</script>";
        } else {
            // Safe to delete
            $sql = "DELETE FROM buku WHERE buku_id='$id'";
            $result = mysqli_query($sambungan, $sql);

            if ($result) {
                echo "<script>alert('Buku berjaya dipadam!'); window.location='buku_senarai.php';</script>";
            } else {
                echo "<script>alert('Buku gagal dipadam!'); window.location='buku_delete.php';</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Padam Buku</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="form.css"> <!-- shared CSS -->
  <script>
    function confirmDelete() {
      return confirm("Adakah anda pasti mahu memadam buku ini?");
    }
  </script>
</head>
<body>
  <div class="form-box">
    <div class="form-header"> Padam Buku </div>

    <!-- Step 1: Choose Buku ID -->
    <?php if(!$buku) { ?>
    <form action="buku_delete.php" method="post">
      <label for="buku_id">Pilih ID Buku</label>
      <select id="buku_id" name="buku_id" required>
        <option value="">-- Pilih Buku --</option>
        <?php while($row = mysqli_fetch_assoc($bukuList)) { ?>
          <option value="<?php echo $row['buku_id']; ?>">
            <?php echo $row['buku_id']." - ".$row['tajuk']." (".$row['status_buku'].")"; ?>
          </option>
        <?php } ?>
      </select>
      <button type="submit" name="search">Cari</button>
    </form>
    <?php } ?>

    <!-- Step 2: Confirm delete -->
    <?php if($buku) { ?>
    <form action="buku_delete.php" method="post" onsubmit="return confirmDelete();">
      <label for="buku_id">ID Buku</label>
      <input type="text" id="buku_id" name="buku_id" value="<?php echo $buku['buku_id']; ?>" readonly>

      <p style="color:red; font-weight:bold; margin-top:15px;">
        Adakah anda pasti mahu memadam buku ini?
      </p>

      <button type="submit" name="delete">Padam</button>
    </form>
    <?php } ?>
  </div>
</body>
</html>