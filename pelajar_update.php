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

if (isset($_POST['update'])) {
    $id          = $_POST['pelajar_id'];
    $nama_pertama= $_POST['nama_pertama'];
    $nama_akhir  = $_POST['nama_akhir'];
    $darjah      = $_POST['tahun'];
    $kelas       = $_POST['kelas'];

    $sql = "UPDATE pelajar SET 
            nama_pertama='$nama_pertama',
            nama_akhir='$nama_akhir',
            tahun='$darjah',
            kelas='$kelas'
            WHERE pelajar_id='$id'";
    $result = mysqli_query($sambungan, $sql);

    if ($result) {
        echo "<script>alert('Pelajar berjaya dikemaskini!'); window.location='pelajar_senarai.php';</script>";
    } else {
        echo "<script>alert('Pelajar gagal dikemaskini!'); window.location='pelajar_update.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Kemaskini Pelajar</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="form.css">
</head>
<body>
  <div class="form-box">
    <div class="form-header"> Kemaskini Pelajar </div>

    <!-- Step 1: Choose Pelajar ID -->
    <?php if(!$pelajar) { ?>
    <form action="pelajar_update.php" method="post">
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

    <!-- Step 2: Prefilled form -->
    <?php if($pelajar) { ?>
    <form action="pelajar_update.php" method="post">
      <label for="pelajar_id">ID Pelajar</label>
      <input type="text" id="pelajar_id" name="pelajar_id" value="<?php echo $pelajar['pelajar_id']; ?>" readonly>

      <label for="nama_pertama">Nama Pertama</label>
      <input type="text" id="nama_pertama" name="nama_pertama" value="<?php echo $pelajar['nama_pertama']; ?>" required>

      <label for="nama_akhir">Nama Akhir</label>
      <input type="text" id="nama_akhir" name="nama_akhir" value="<?php echo $pelajar['nama_akhir']; ?>" required>

      <label for="darjah">Darjah</label>
      <select id="darjah" name="tahun" required>
        <option value="1" <?php if($pelajar['tahun']=="1") echo "selected"; ?>>Darjah 1</option>
        <option value="2" <?php if($pelajar['tahun']=="2") echo "selected"; ?>>Darjah 2</option>
        <option value="3" <?php if($pelajar['tahun']=="3") echo "selected"; ?>>Darjah 3</option>
        <option value="4" <?php if($pelajar['tahun']=="4") echo "selected"; ?>>Darjah 4</option>
        <option value="5" <?php if($pelajar['tahun']=="5") echo "selected"; ?>>Darjah 5</option>
        <option value="6" <?php if($pelajar['tahun']=="6") echo "selected"; ?>>Darjah 6</option>
      </select>

      <label for="kelas">Kelas</label>
      <input type="text" id="kelas" name="kelas" value="<?php echo $pelajar['kelas']; ?>" required>

      <button type="submit" name="update">Kemaskini</button>
    </form>
    <?php } ?>
  </div>
</body>
</html>