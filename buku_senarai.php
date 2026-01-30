<?php
include("sambungan.php");
include("check_session.php");

$sql = "SELECT * FROM buku ORDER BY buku_id";
$data = mysqli_query($sambungan, $sql);

if (!$data) {
    die("Query gagal: " . mysqli_error($sambungan));
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Senarai Buku</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="list.css"> <!-- standardized design -->
</head>
<body>
  <h3 class="senarai-title"> SENARAI BUKU </h3>
  <div class="senarai-box">
    <table class="senarai-table">
      <tr>
        <th>ID Buku</th>
        <th>Tajuk</th>
        <th>Pengarang</th>
        <th>ISBN</th>
        <th>Kategori</th>
        <th>Status</th>
      </tr>
      <?php while ($buku = mysqli_fetch_array($data)) { ?>
      <tr>
        <td><?php echo $buku['buku_id']; ?></td>
        <td><?php echo $buku['tajuk']; ?></td>
        <td><?php echo $buku['pengarang']; ?></td>
        <td><?php echo $buku['isbn']; ?></td>
        <td><?php echo $buku['kategori']; ?></td>
        <td>
          <?php 
          if ($buku['status_buku'] == "DIPINJAM") {
              echo "<a href='pinjaman_senarai.php?buku_id=".$buku['buku_id']."' style='color:blue; font-weight:bold;'>DIPINJAM</a>";
          } else {
              echo $buku['status_buku'];
          }
          ?>
        </td>
      </tr>
      <?php } ?>
    </table>
  </div>
</body>
</html>