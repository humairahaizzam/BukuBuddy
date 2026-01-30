<?php
include("sambungan.php");
include("check_session.php");

// Auto-update overdue loans
$today = date("Y-m-d");
mysqli_query($sambungan, "
    UPDATE pinjaman 
    SET status_pinjaman='LEWAT' 
    WHERE status_pinjaman='AKTIF' 
    AND tarikh_jangka < '$today'
");

// Auto-generate DENDA
$sqlOverdue = "
    SELECT p.pinjaman_id, p.pelajar_id, DATEDIFF('$today', p.tarikh_jangka) AS bil_hari
    FROM pinjaman p
    WHERE p.status_pinjaman='LEWAT'
    AND p.pinjaman_id NOT IN (SELECT pinjaman_id FROM denda)
";
$resultOverdue = mysqli_query($sambungan, $sqlOverdue);

while ($row = mysqli_fetch_array($resultOverdue)) {
    $pinjaman_id = $row['pinjaman_id'];
    $pelajar_id  = $row['pelajar_id'];
    $bil_hari    = $row['bil_hari'];
    $jumlah_denda = $bil_hari * 1; // RM1 per day

    $latest = mysqli_query($sambungan, "SELECT MAX(denda_id) AS maxid FROM denda");
    $latestRow = mysqli_fetch_array($latest);
    $maxid = $latestRow['maxid'];
    $num = intval(substr($maxid, 1)) + 1;
    $newid = "D" . str_pad($num, 3, "0", STR_PAD_LEFT);

    mysqli_query($sambungan, "
        INSERT INTO denda (denda_id, pinjaman_id, pelajar_id, jumlah_denda, status_bayaran)
        VALUES ('$newid', '$pinjaman_id', '$pelajar_id', '$jumlah_denda', 'BELUM BAYAR')
    ");
}

// Handle search + filter
$search = $_POST['search'] ?? "";
$status_filter = $_POST['status_filter'] ?? "";

$sql = "SELECT * FROM pinjaman WHERE 
        (pinjaman_id LIKE '%$search%' 
        OR buku_id LIKE '%$search%' 
        OR staff_id LIKE '%$search%' 
        OR pelajar_id LIKE '%$search%')";

if ($status_filter != "" && $status_filter != "ALL") {
    $sql .= " AND status_pinjaman='$status_filter'";
}

$sql .= " ORDER BY pinjaman_id";
$data = mysqli_query($sambungan, $sql);
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Senarai Pinjaman</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="list.css">
</head> 

<body>
  <h3 class="senarai-title"> SENARAI PINJAMAN </h3>

  <!-- Search + Filter Form -->
  <form method="post" style="margin-bottom:15px; text-align:center;">
    <input type="text" name="search" placeholder="Cari ID / Pelajar / Buku" value="<?php echo $search; ?>">
    <select name="status_filter">
      <option value="ALL" <?php if($status_filter=="ALL") echo "selected"; ?>>Semua Status</option>
      <option value="AKTIF" <?php if($status_filter=="AKTIF") echo "selected"; ?>>Aktif</option>
      <option value="DIPULANG" <?php if($status_filter=="DIPULANG") echo "selected"; ?>>Dipulang</option>
      <option value="LEWAT" <?php if($status_filter=="LEWAT") echo "selected"; ?>>Lewat</option>
    </select>
    <button type="submit">Cari</button>
  </form>

  <div class="senarai-box">
    <table class="senarai-table">
      <tr>
        <th>ID Pinjaman</th>
        <th>ID Buku</th>
        <th>ID Staff</th>
        <th>ID Pelajar</th>
        <th>Tarikh Pinjam</th>
        <th>Tarikh Jangka</th>
        <th>Tarikh Pulang</th>
        <th>Status</th>
        <th>Bil Hari</th>
        <th>Tindakan</th>
      </tr>
      <?php while ($pinjaman = mysqli_fetch_array($data)) { 
        $bil_hari = '';
        if (!empty($pinjaman['tarikh_jangka']) && $pinjaman['status_pinjaman']=='LEWAT') {
            $bil_hari = ceil((strtotime($today) - strtotime($pinjaman['tarikh_jangka'])) / (60*60*24));
        }
      ?>
      <tr class="<?php echo ($pinjaman['status_pinjaman']=='LEWAT') ? 'overdue' : ''; ?>">
        <td><?php echo $pinjaman['pinjaman_id']; ?></td>
        <td><?php echo $pinjaman['buku_id']; ?></td>
        <td><?php echo $pinjaman['staff_id']; ?></td>
        <td><?php echo $pinjaman['pelajar_id']; ?></td>
        <td><?php echo $pinjaman['tarikh_pinjam']; ?></td>
        <td><?php echo $pinjaman['tarikh_jangka']; ?></td>
        <td><?php echo $pinjaman['tarikh_pulang']; ?></td>
        <td><?php echo $pinjaman['status_pinjaman']; ?></td>
        <td><?php echo $bil_hari; ?></td>
        <td>
          <?php if ($pinjaman['status_pinjaman'] == 'LEWAT') { ?>
            <a href="denda_update.php?pinjaman_id=<?php echo $pinjaman['pinjaman_id']; ?>">
              <button>Kemaskini Denda</button>
            </a>
          <?php } ?>
        </td>
      </tr>
      <?php } ?>
    </table>
  </div>
</body>
</html>