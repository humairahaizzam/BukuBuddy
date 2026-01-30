<?php
include("sambungan.php");
include("check_session.php");

$showModal = false;
$jumlahPending = 0;

// Only Admin should trigger popup
if (isset($_SESSION['status']) && $_SESSION['status'] === "ADMIN") {
    $pending = mysqli_query($sambungan, "SELECT COUNT(*) AS jumlah 
                                        FROM staff 
                                        WHERE status_staff='ADMIN' AND approved='PENDING'");
    $row = mysqli_fetch_array($pending);
    if ($row && $row['jumlah'] > 0) {
        $showModal = true;
        $jumlahPending = $row['jumlah'];
    }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>BukuBuddy Utama</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #4B2E39, #9CAF88);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .utama-container {
      width: 1200px;
      height: 800px;
      background-color: #F7E7CE;
      border-radius: 30px;
      box-shadow: 0 0 30px rgba(0,0,0,0.3);
      overflow: hidden;
      display: flex;
      flex-direction: column;
    }

    .navbar {
      background-color: #4B2E39;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 30px;
    }

    .navbar .logo a {
      color: white;
      text-decoration: none;
      font-size: 30px;
      font-weight: bold;
      cursor: pointer;
    }

    .navbar .nav-links a {
      color: white;
      text-decoration: none;
      margin-left: 45px;
      font-weight: 600;
      font-size: 18px;
      transition: all 0.3s ease;
      position: relative;
    }

    .navbar .nav-links a:hover {
      font-size: 20px;
      color: #9CAF88;
      text-shadow: 0 0 2px white;
    }

    .nav-separator {
      height: 15px;
      background: linear-gradient(to right, #4B2E39, #9CAF88);
      border-radius: 10px;
      margin: 0 -10px;
    }

    .content {
      flex: 1;
      border: none;
      background-color: #fff;
    }

    /* Modal overlay */
    .modal-overlay {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.4);
      backdrop-filter: blur(5px);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 999;
    }

    .modal-box {
      position: relative;
      background: #fff;
      padding: 30px;
      border-radius: 15px;
      text-align: center;
      box-shadow: 0 0 20px rgba(0,0,0,0.5);
      max-width: 400px;
    }

    .modal-box h2 {
      margin-bottom: 15px;
      color: #4B2E39;
    }

    .modal-box p {
      margin-bottom: 20px;
      font-size: 16px;
      color: #333;
    }

    .modal-box a {
      display: inline-block;
      padding: 10px 20px;
      background: #9CAF88;
      color: #fff;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
    }

    .modal-box a:hover {
      background: #4B2E39;
    }

    /* Close button (X) */
    .close-btn {
      position: absolute;
      top: 10px;
      right: 15px;
      font-size: 20px;
      font-weight: bold;
      color: #4B2E39;
      cursor: pointer;
      transition: 0.3s;
    }

    .close-btn:hover {
      color: #9CAF88;
    }
  </style>
</head>
<body>
  <div class="utama-container">
    <!-- Top Navigation -->
    <div class="navbar">
      <div class="logo">
        <a href="home.html" target="kandungan">BukuBuddy</a>
      </div>
      <div class="nav-links">
        <a href="menu_staff.php" target="kandungan">Staff</a>
        <a href="menu_pelajar.php" target="kandungan">Pelajar</a>
        <a href="menu_buku.php" target="kandungan">Buku</a>
        <a href="menu_pinjaman.php" target="kandungan">Pinjaman</a>
        <a href="menu_denda.php" target="kandungan">Denda</a>
        <a href="laporan_pilihan.php" target="kandungan">Laporan</a>
        <a href="logout.php" target="_top">Keluar</a>
      </div>
    </div>

    <div class="nav-separator"></div>

    <iframe class="content" src="home.html" name="kandungan"></iframe>
  </div>

  <!-- Show modal only if Admin AND pending approvals -->
  <?php if ($showModal && $_SESSION['status'] === "ADMIN") { ?>
    <div class="modal-overlay" id="approvalModal">
      <div class="modal-box">
        <span class="close-btn" onclick="document.getElementById('approvalModal').style.display='none'">&times;</span>
        <h2>Kelulusan Admin Diperlukan</h2>
        <p>Ada <?php echo $jumlahPending; ?> permintaan pendaftaran Admin menunggu kelulusan.</p>
        <a href="staff_approve.php" target="kandungan">Pergi ke Kelulusan</a>
      </div>
    </div>
  <?php } ?>
</body>
</html>