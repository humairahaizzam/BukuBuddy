<?php 
include("sambungan.php"); 
include("check_session.php"); 

// Step 1: Get all Buku IDs for dropdown
$bukuList = mysqli_query($sambungan, "SELECT buku_id, tajuk FROM buku");

$buku = null;
if (isset($_POST['search'])) {
    $id = $_POST['buku_id'];
    $sql = "SELECT * FROM buku WHERE buku_id='$id'";
    $result = mysqli_query($sambungan, $sql);
    $buku = mysqli_fetch_assoc($result);
}

if (isset($_POST['update'])) {
    $id       = $_POST['buku_id'];
    $tajuk    = $_POST['tajuk'];
    $pengarang= $_POST['pengarang'];
    $isbn     = $_POST['isbn'];
    $kategori = $_POST['kategori'];
    $status   = $_POST['status_buku'];

    // Check duplicate ISBN (exclude current book)
    $check_sql = "SELECT * FROM buku WHERE isbn='$isbn' AND buku_id!='$id'";
    $check_result = mysqli_query($sambungan, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>alert('ISBN ini sudah digunakan oleh buku lain!'); window.location='buku_update.php';</script>";
    } else {
        $sql = "UPDATE buku SET 
                tajuk='$tajuk',
                pengarang='$pengarang',
                isbn='$isbn',
                kategori='$kategori',
                status_buku='$status'
                WHERE buku_id='$id'";
        $result = mysqli_query($sambungan, $sql);

        if ($result) {
            echo "<script>alert('Buku berjaya dikemaskini!'); window.location='buku_senarai.php';</script>";
        } else {
            echo "<script>alert('Buku gagal dikemaskini!'); window.location='buku_update.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Kemaskini Buku</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="form.css">
</head>
<body>
  <div class="form-box">
    <div class="form-header"> Kemaskini Buku </div>

    <!-- Step 1: Choose Buku ID -->
    <?php if(!$buku) { ?>
    <form action="buku_update.php" method="post">
      <label for="buku_id">Pilih ID Buku</label>
      <select id="buku_id" name="buku_id" required>
        <option value="">-- Pilih Buku --</option>
        <?php while($row = mysqli_fetch_assoc($bukuList)) { ?>
          <option value="<?php echo $row['buku_id']; ?>">
            <?php echo $row['buku_id']." - ".$row['tajuk']; ?>
          </option>
        <?php } ?>
      </select>
      <button type="submit" name="search">Cari</button>
    </form>
    <?php } ?>

    <!-- Step 2: Prefilled form -->
    <?php if($buku) { ?>
    <form action="buku_update.php" method="post">
      <label for="buku_id">ID Buku</label>
      <input type="text" id="buku_id" name="buku_id" value="<?php echo $buku['buku_id']; ?>" readonly>

      <label for="tajuk">Tajuk</label>
      <input type="text" id="tajuk" name="tajuk" value="<?php echo $buku['tajuk']; ?>" required>

      <label for="pengarang">Pengarang</label>
      <input type="text" id="pengarang" name="pengarang" value="<?php echo $buku['pengarang']; ?>" required>

      <label for="isbn">ISBN</label>
      <input type="text" id="isbn" name="isbn" value="<?php echo $buku['isbn']; ?>" required>

      <label for="kategori">Kategori</label>
      <select id="kategori" name="kategori" required>
        <option value="CERITA DONGENG" <?php if($buku['kategori']=="CERITA DONGENG") echo "selected"; ?>>Cerita Dongeng</option>
        <option value="NOVEL REMAJA" <?php if($buku['kategori']=="NOVEL REMAJA") echo "selected"; ?>>Novel Remaja</option>
        <option value="ILMU PENGETAHUAN" <?php if($buku['kategori']=="ILMU PENGETAHUAN") echo "selected"; ?>>Ilmu Pengetahuan</option>
        <option value="SEJARAH" <?php if($buku['kategori']=="SEJARAH") echo "selected"; ?>>Sejarah</option>
        <option value="AGAMA" <?php if($buku['kategori']=="AGAMA") echo "selected"; ?>>Agama</option>
      </select>

      <label for="status_buku">Status</label>
      <select id="status_buku" name="status_buku" required>
        <option value="ADA" <?php if($buku['status_buku']=="ADA") echo "selected"; ?>>Ada</option>
        <option value="DIPINJAM" <?php if($buku['status_buku']=="DIPINJAM") echo "selected"; ?>>Dipinjam</option>
      </select>

      <button type="submit" name="update">Kemaskini</button>
    </form>
    <?php } ?>
  </div>
</body>
</html>