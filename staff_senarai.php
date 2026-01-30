<?php
include("sambungan.php");
include("check_session.php");

// Allow both ADMIN and PUSTAKAWAN to view staff list
if ($_SESSION['status'] != "ADMIN" && $_SESSION['status'] != "PUSTAKAWAN") {
    echo "<script>alert('Akses ditolak: hanya staff dibenarkan'); window.location='utama.php';</script>";
    exit();
}

$sql = "SELECT * FROM staff ORDER BY staff_id";
$data = mysqli_query($sambungan, $sql);

// Banner message + color based on role
if ($_SESSION['status'] == "ADMIN") {
    $bannerText  = "Mod: Akses Penuh (ADMIN)";
    $bannerColor = "lightgreen";   // green background for ADMIN
} else {
    $bannerText  = "Mod: Terhad (PUSTAKAWAN)";
    $bannerColor = "orange";       // orange background for PUSTAKAWAN
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Senarai Staff</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="list.css"> <!-- standardized design -->
</head> 

<body>
  <h3 class="senarai-title"> SENARAI STAFF </h3>

  <!-- Banner -->
  <div style="text-align:center; font-weight:bold; padding:10px; background-color:<?php echo $bannerColor; ?>; border-radius:8px; margin:10px auto; width:50%;">
    <?php echo $bannerText; ?>
  </div>

  <div class="senarai-box">
    <table class="senarai-table">
      <tr>
        <th>ID Staff</th>
        <th>Nama Staff</th>
        <th>No Telefon</th>
        <th>Status</th>
      </tr>
      <?php while ($staff = mysqli_fetch_assoc($data)) { ?>
      <tr>
        <td><?php echo htmlspecialchars($staff['staff_id']); ?></td>
        <td><?php echo htmlspecialchars($staff['nama_pertama_staff']." ".$staff['nama_akhir_staff']); ?></td>
        <td><?php echo htmlspecialchars($staff['no_telefon']); ?></td>
        <td><?php echo htmlspecialchars($staff['status_staff']); ?></td>
      </tr>
      <?php } ?>
    </table>
  </div>
</body>
</html>