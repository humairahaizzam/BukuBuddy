<?php
include("sambungan.php");
include("check_session.php");

// Fetch denda with bil_hari from pinjaman
$sql = "SELECT d.denda_id, d.pinjaman_id, d.pelajar_id, d.jumlah_denda, d.tarikh_bayar, d.status_bayaran, p.bil_hari
        FROM denda d
        JOIN pinjaman p ON d.pinjaman_id = p.pinjaman_id
        ORDER BY d.denda_id";
$data = mysqli_query($sambungan, $sql);
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Senarai Denda</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="list.css"> <!-- standardized design -->
</head> 

<body>
  <h3 class="senarai-title"> SENARAI DENDA </h3>
  <div class="senarai-box">
    <table class="senarai-table">
      <tr>
        <th>ID Denda</th>
        <th>ID Pinjaman</th>
        <th>ID Pelajar</th>
        <th>Jumlah Denda (RM)</th>
        <th>Bil Hari Lewat</th>
        <th>Tarikh Bayar</th>
        <th>Status Bayaran</th>
      </tr>
      <?php while ($denda = mysqli_fetch_array($data)) { ?>
      <tr>
        <td><?php echo $denda['denda_id']; ?></td>
        <td><?php echo $denda['pinjaman_id']; ?></td>
        <td><?php echo $denda['pelajar_id']; ?></td>
        <td><?php echo number_format($denda['jumlah_denda'], 2); ?></td>
        <td><?php echo $denda['bil_hari']; ?></td>
        <td><?php echo $denda['tarikh_bayar'] ? $denda['tarikh_bayar'] : '-'; ?></td>
        <td style="font-weight:bold; color:<?php echo ($denda['status_bayaran']=='BELUM BAYAR'?'red':'green'); ?>">
          <?php echo $denda['status_bayaran']; ?>
        </td>
      </tr>
      <?php } ?>
    </table>
  </div>
</body>
</html>