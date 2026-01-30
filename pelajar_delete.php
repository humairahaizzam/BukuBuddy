<?php 
include("sambungan.php"); 
include("check_session.php"); 

// Step 1: Get all Pelajar IDs for dropdown
$pelajarList = mysqli_query($sambungan, "SELECT pelajar_id, nama_pertama, nama_akhir FROM pelajar");

$pelajar = null;
if (isset($_POST['search'])) {
    $id = $_POST['pelajar_id'];
    $sql = "SELECT * FROM pelajar WHERE pelajar_id='$id'";
    $result = mysqli_query($sambungan, $sql);
    $pelajar = mysqli_fetch_assoc($result);
}

if (isset($_POST['delete'])) {
    $id = $_POST['pelajar_id'];
    $sql = "DELETE FROM pelajar WHERE pelajar_id='$id'";
    $result = mysqli_query($sambungan, $sql);

    if ($result) {
        echo "<script>alert('Pelajar berjaya dipadam!'); window.location='pelajar_senarai.php';</script>";
    } else {
        echo "<script>alert('Pelajar gagal dipadam!'); window.location='pelajar_delete.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Padam Pelajar</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="form.css">
</head>
<body>
  <div class="form-box">
    <div class="form-header"> Padam Pelajar </div>

    <!-- Step 1: Choose Pelajar ID -->
    <?php if(!$pelajar) { ?>
    <form action="pelajar_delete.php" method="post">
      <label for="pelajar_id">Pilih ID Pelajar</label>
      <select id="pelajar_id" name="pelajar_id" required>
        <option value="">-- Pilih Pelajar --</option>
        <?php while($row = mysqli_fetch_assoc($pelajarList)) { ?>
          <option value="<?php echo $row['pelajar_id']; ?>">
            <?php echo $row['pelajar_id']." - ".$row['nama_pertama']." ".$row['nama_akhir']; ?>
          </option>
        <?php } ?>
      </select>
      <button type="submit" name="search">Cari</button>
    </form>
    <?php } ?>

    <!-- Step 2: Confirm delete -->
    <?php if($pelajar) { ?>
    <form action="pelajar_delete.php" method="post">
      <label for="pelajar_id">ID Pelajar</label>
      <input type="text" id="pelajar_id" name="pelajar_id" value="<?php echo $pelajar['pelajar_id']; ?>" readonly>

      <p style="color:red; font-weight:bold; margin-top:15px;">
        Adakah anda pasti mahu memadam pelajar ini?
      </p>

      <button type="submit" name="delete">Padam</button>
    </form>
    <?php } ?>
  </div>
</body>
</html>