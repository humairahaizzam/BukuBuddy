<?php
include("sambungan.php");
$pilihan = $_POST["pilihan"];
$bil = 1;

switch ($pilihan) {
    case 1:
        $sql = "SELECT * FROM pinjaman WHERE status_pinjaman='DIPINJAM'";
        $tajuk = "Senarai Semua Pinjaman Aktif";
        break;
    case 2:
        $pelajar_id = $_POST["pelajar_id"];
        $sql = "SELECT * FROM pinjaman WHERE pelajar_id='$pelajar_id'";
        $tajuk = "Pinjaman Mengikut Pelajar ($pelajar_id)";
        break;
    case 3:
        $buku_id = $_POST["buku_id"];
        $sql = "SELECT * FROM pinjaman WHERE buku_id='$buku_id'";
        $tajuk = "Pinjaman Mengikut Buku ($buku_id)";
        break;
    case 4:
        $sql = "SELECT * FROM denda WHERE status_bayaran='BELUM BAYAR'";
        $tajuk = "Senarai Denda Belum Dibayar";
        break;
    case 5:
        $pelajar_id = $_POST["pelajar_id"];
        $sql = "SELECT denda.* FROM denda 
                JOIN pinjaman ON denda.pinjaman_id = pinjaman.pinjaman_id 
                WHERE pinjaman.pelajar_id='$pelajar_id'";
        $tajuk = "Denda Mengikut Pelajar ($pelajar_id)";
        break;
}
$data = mysqli_query($sambungan, $sql);
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title><?php echo $tajuk; ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="list.css">
  <style>
    .print-btn {
      margin: 15px;
      padding: 10px 20px;
      background-color: #4B2E39;
      color: #fff;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-family: 'Poppins', sans-serif;
    }
    .print-btn:hover {
      background-color: #9CAF88;
    }
  </style>
</head>
<body>
  <h3 class="senarai-title"> ✿ <?php echo strtoupper($tajuk); ?> ✿ </h3>

  <div class="senarai-box">
    <table class="senarai-table">
      <tr>
        <?php if ($pilihan <= 3) { ?>
          <th>Bil</th><th>ID Pinjaman</th><th>ID Pelajar</th><th>ID Buku</th>
          <th>ID Staff</th><th>Tarikh Pinjam</th><th>Tarikh Jangka</th>
          <th>Tarikh Pulang</th><th>Status</th>
        <?php } else { ?>
          <th>Bil</th><th>ID Denda</th><th>ID Pinjaman</th>
          <th>Jumlah Denda (RM)</th><th>Status Bayaran</th>
        <?php } ?>
      </tr>

      <?php while ($row = mysqli_fetch_array($data)) { ?>
      <tr>
        <td><?php echo $bil; ?></td>
        <?php if ($pilihan <= 3) { ?>
          <td><?php echo $row['pinjaman_id']; ?></td>
          <td><?php echo $row['pelajar_id']; ?></td>
          <td><?php echo $row['buku_id']; ?></td>
          <td><?php echo $row['staff_id']; ?></td>
          <td><?php echo $row['tarikh_pinjam']; ?></td>
          <td><?php echo $row['tarikh_jangka']; ?></td>
          <td><?php echo $row['tarikh_pulang']; ?></td>
          <td><?php echo $row['status_pinjaman']; ?></td>
        <?php } else { ?>
          <td><?php echo $row['denda_id']; ?></td>
          <td><?php echo $row['pinjaman_id']; ?></td>
          <td><?php echo number_format($row['jumlah_denda'],2); ?></td>
          <td><?php echo $row['status_bayaran']; ?></td>
        <?php } ?>
      </tr>
      <?php $bil++; } ?>
    </table>
  </div>

  <center><button class="print-btn" onclick="window.print()">Cetak Laporan</button></center>
</body>
</html>