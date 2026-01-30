<?php
include("sambungan.php");
include("check_session.php");

$sql = "SELECT * FROM pelajar ORDER BY pelajar_id";
$data = mysqli_query($sambungan, $sql);
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Senarai Pelajar</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="list.css"> <!-- standardized design -->
</head> 

<body>
  <h3 class="senarai-title"> SENARAI PELAJAR </h3>
  <div class="senarai-box">
    <table class="senarai-table">
      <tr>
        <th>ID Pelajar</th>
        <th>Nama Pelajar</th>
        <th>Tahun</th>
        <th>Kelas</th>
      </tr>
      <?php while ($pelajar = mysqli_fetch_array($data)) { ?>
      <tr>
        <td><?php echo $pelajar['pelajar_id']; ?></td>
        <td><?php echo $pelajar['nama_pertama']." ".$pelajar['nama_akhir']; ?></td>
        <td><?php echo $pelajar['tahun']; ?></td>
        <td><?php echo $pelajar['kelas']; ?></td>
      </tr>
      <?php } ?>
    </table>
  </div>
</body>
</html>