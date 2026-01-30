<?php 
include("sambungan.php"); 
include("check_session.php"); 

if (isset($_POST['insert'])) {
    $tajuk     = $_POST['tajuk'];
    $pengarang = $_POST['pengarang'];
    $isbn      = $_POST['isbn'];
    $kategori  = $_POST['kategori'];

    // Step 1: Check if book already exists (by ISBN)
    $check_sql = "SELECT * FROM buku WHERE isbn='$isbn'";
    $check_result = mysqli_query($sambungan, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>alert('Buku dengan ISBN ini sudah wujud!'); window.location='buku_insert.php';</script>";
    } else {
        // Step 2: Generate next buku_id in format B001, B002, ...
        $sql_id = "SELECT MAX(buku_id) AS last_id FROM buku";
        $result_id = mysqli_query($sambungan, $sql_id);
        $row = mysqli_fetch_assoc($result_id);
        $last_id = $row['last_id'];

        if ($last_id) {
            $num = intval(substr($last_id, 1)) + 1; // remove 'B' and increment
            $new_id = "B" . str_pad($num, 3, "0", STR_PAD_LEFT);
        } else {
            $new_id = "B001"; // first record
        }

        // Step 3: Force status to ADA (always available when first added)
        $status = "ADA";

        $sql = "INSERT INTO buku (buku_id, tajuk, pengarang, isbn, kategori, status_buku)
                VALUES ('$new_id', '$tajuk', '$pengarang', '$isbn', '$kategori', '$status')";
        $result = mysqli_query($sambungan, $sql);

        if ($result) {
            echo "<script>alert('Buku berjaya ditambah dengan ID $new_id!'); window.location='buku_senarai.php';</script>";
        } else {
            echo "<script>alert('Buku gagal ditambah!'); window.location='buku_insert.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Tambah Buku</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="form.css"> <!-- shared CSS -->
</head>
<body>
  <div class="form-box">
    <div class="form-header"> Tambah Buku </div>
    <form action="buku_insert.php" method="post">
      <label for="tajuk">Tajuk</label>
      <input type="text" id="tajuk" name="tajuk" placeholder="Masukkan tajuk penuh buku" required>

      <label for="pengarang">Pengarang</label>
      <input type="text" id="pengarang" name="pengarang" placeholder="Nama pengarang utama" required>

      <label for="isbn">ISBN</label>
      <input type="text" id="isbn" name="isbn" placeholder="Nombor ISBN rasmi" required>

      <label for="kategori">Kategori</label>
      <select id="kategori" name="kategori" required>
        <option value="">-- Pilih kategori --</option>
        <option value="CERITA DONGENG">Cerita Dongeng</option>
        <option value="NOVEL REMAJA">Novel Remaja</option>
        <option value="ILMU PENGETAHUAN">Ilmu Pengetahuan</option>
        <option value="SEJARAH">Sejarah</option>
        <option value="AGAMA">Agama</option>
      </select>

      <!-- Status is no longer selectable, always ADA -->
      <p style="margin-top:10px; font-weight:bold; color:green;">
        Status awal buku: ADA
      </p>

      <button type="submit" name="insert">Tambah</button>
    </form>
  </div>
</body>
</html>