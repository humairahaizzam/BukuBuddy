<?php
include("sambungan.php");
include("check_session.php");

// Only Admin can access
if ($_SESSION['status'] != "ADMIN") {
    echo "<script>alert('Akses ditolak: hanya ADMIN boleh meluluskan.'); window.location='utama.php';</script>";
    exit();
}

// Get all pending Admin requests
$sql = "SELECT * FROM staff WHERE status_staff='ADMIN' AND approved='PENDING' ORDER BY staff_id";
$data = mysqli_query($sambungan, $sql);
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Kelulusan Admin</title>
  <link rel="stylesheet" href="list.css">
</head>
<body>
  <h3 class="senarai-title"> Kelulusan Admin Baru </h3>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <div class="senarai-box">
    <table class="senarai-table">
      <tr>
        <th>ID Staff</th>
        <th>Nama</th>
        <th>No Telefon</th>
        <th>Tindakan</th>
      </tr>
      <?php while ($staff = mysqli_fetch_array($data)) { ?>
      <tr>
        <td><?php echo $staff['staff_id']; ?></td>
        <td><?php echo $staff['nama_pertama_staff']." ".$staff['nama_akhir_staff']; ?></td>
        <td><?php echo $staff['no_telefon']; ?></td>
        <td>
          <a href="staff_approve_action.php?id=<?php echo $staff['staff_id']; ?>&action=approve" style="color:green;">Luluskan</a> |
          <a href="staff_approve_action.php?id=<?php echo $staff['staff_id']; ?>&action=reject" style="color:red;">Tolak</a>
        </td>
      </tr>
      <?php } ?>
    </table>
  </div>
</body>
</html>