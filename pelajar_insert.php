<?php 
include("sambungan.php"); 
include("check_session.php"); 

if (isset($_POST['insert'])) {
    $nama_pertama = $_POST['nama_pertama'];
    $nama_akhir   = $_POST['nama_akhir'];
    $darjah       = $_POST['tahun'];
    $kelas        = $_POST['kelas'];

    // Generate next pelajar_id in format P001, P002, ...
    $sql_id = "SELECT MAX(pelajar_id) AS last_id FROM pelajar";
    $result_id = mysqli_query($sambungan, $sql_id);
    $row = mysqli_fetch_assoc($result_id);
    $last_id = $row['last_id'];

    if ($last_id) {
        // Remove 'P' and increment number
        $num = intval(substr($last_id, 1)) + 1;
        $new_id = "P" . str_pad($num, 3, "0", STR_PAD_LEFT);
    } else {
        // First record
        $new_id = "P001";
    }

    $sql = "INSERT INTO pelajar (pelajar_id, nama_pertama, nama_akhir, tahun, kelas)
            VALUES ('$new_id', '$nama_pertama', '$nama_akhir', '$darjah', '$kelas')";
    $result = mysqli_query($sambungan, $sql);

    if ($result) {
        echo "<script>alert('Pelajar berjaya ditambah dengan ID $new_id!'); window.location='pelajar_senarai.php';</script>";
    } else {
        echo "<script>alert('Pelajar gagal ditambah!'); window.location='pelajar_insert.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Tambah Pelajar</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="form.css"> <!-- reuse CRUD design -->
</head>
<body>
  <div class="form-box">
    <div class="form-header"> Tambah Pelajar </div>
    <form action="pelajar_insert.php" method="post">
      <label for="nama_pertama">Nama Pertama</label>
      <input type="text" id="nama_pertama" name="nama_pertama" placeholder="Masukkan nama pertama" required>

      <label for="nama_akhir">Nama Akhir</label>
      <input type="text" id="nama_akhir" name="nama_akhir" placeholder="Masukkan nama akhir" required>

      <label for="darjah">Darjah</label>
      <select id="darjah" name="tahun" required>
        <option value="">-- Pilih Darjah --</option>
        <option value="1">Darjah 1</option>
        <option value="2">Darjah 2</option>
        <option value="3">Darjah 3</option>
        <option value="4">Darjah 4</option>
        <option value="5">Darjah 5</option>
        <option value="6">Darjah 6</option>
      </select>

      <label for="kelas">Kelas</label>
      <input type="text" id="kelas" name="kelas" placeholder="Contoh: 5 Amanah" required>

      <button type="submit" name="insert">Tambah</button>
    </form>
  </div>
</body>
</html>