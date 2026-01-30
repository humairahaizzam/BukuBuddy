<?php 
include("sambungan.php"); 
include("check_session.php"); 

$isAdmin = ($_SESSION['status'] === "ADMIN");

if ($isAdmin && isset($_POST['insert'])) {
    $staff_id     = $_POST['staff_id'];              // e.g. S001
    $nama_pertama = $_POST['nama_pertama_staff'];    // first name
    $nama_akhir   = $_POST['nama_akhir_staff'];      // last name
    $no_telefon   = $_POST['no_telefon'];
    $kata_laluan  = $_POST['kata_laluan'];
    $status       = $_POST['status_staff'];          // ADMIN / PUSTAKAWAN

    $sql = "INSERT INTO staff (staff_id, nama_pertama_staff, nama_akhir_staff, no_telefon, kata_laluan, status_staff)
            VALUES ('$staff_id', '$nama_pertama', '$nama_akhir', '$no_telefon', '$kata_laluan', '$status')";
    $result = mysqli_query($sambungan, $sql);

    if ($result) {
        echo "<script>alert('Staff berjaya ditambah!'); window.location='staff_senarai.php';</script>";
    } else {
        echo "<script>alert('Staff gagal ditambah!'); window.location='staff_insert.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Tambah Staff</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="form.css"> <!-- reuse CRUD design -->
</head>
<body>
  <div class="form-box">
    <div class="form-header"> Tambah Staff </div>
    <form action="staff_insert.php" method="post">
      <label for="staff_id">ID Staff</label>
      <input type="text" id="staff_id" name="staff_id" placeholder="Contoh: S001" required <?php if(!$isAdmin) echo "disabled"; ?>>

      <label for="nama_pertama_staff">Nama Pertama</label>
      <input type="text" id="nama_pertama_staff" name="nama_pertama_staff" placeholder="Masukkan nama pertama" required <?php if(!$isAdmin) echo "disabled"; ?>>

      <label for="nama_akhir_staff">Nama Akhir</label>
      <input type="text" id="nama_akhir_staff" name="nama_akhir_staff" placeholder="Masukkan nama akhir" required <?php if(!$isAdmin) echo "disabled"; ?>>

      <label for="no_telefon">No Telefon</label>
      <input type="text" id="no_telefon" name="no_telefon" placeholder="Contoh: 012-3456789" required <?php if(!$isAdmin) echo "disabled"; ?>>

      <label for="kata_laluan">Kata Laluan</label>
      <input type="password" id="kata_laluan" name="kata_laluan" placeholder="Masukkan kata laluan" required <?php if(!$isAdmin) echo "disabled"; ?>>

      <label for="status_staff">Status</label>
      <select id="status_staff" name="status_staff" required <?php if(!$isAdmin) echo "disabled"; ?>>
        <option value="">-- Pilih Status --</option>
        <option value="ADMIN">ADMIN</option>
        <option value="PUSTAKAWAN">PUSTAKAWAN</option>
      </select>

      <?php if($isAdmin) { ?>
        <button type="submit" name="insert">Tambah</button>
      <?php } else { ?>
        <p style="color:red; font-weight:bold; margin-top:15px;">Hanya ADMIN boleh menambah staff.</p>
      <?php } ?>
    </form>
  </div>
</body>
</html>