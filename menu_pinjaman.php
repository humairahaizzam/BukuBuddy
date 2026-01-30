<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$status = $_SESSION['status']; // ADMIN or PUSTAKAWAN
?>
<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Pinjaman Menu</title>
  <!-- Import Poppins font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      height: 100vh; /* full height */
    }

    .menu-container {
      display: flex;
      height: 100vh; /* container fills full height */
    }

    /* Sidebar */
    .menu-sidebar {
      width: 260px;
      background-color: #9CAF88;
      padding: 20px;
      box-sizing: border-box;
      display: flex;
      flex-direction: column;
      border-right: 15px solid #4B2E39; /* border on the right */
    }

    .menu-sidebar h1 {
      color: #4B2E39;
      text-align: center;
      margin-bottom: 30px;
      font-size: 25px;
      font-weight: 700;
      border-bottom: 6px solid #4B2E39; /* underline */
      padding-bottom: 8px;
    }

    .menu-sidebar ul {
      list-style: none;
      padding: 0;
      margin: 0;
      flex: 1; /* push items to fill space */
    }

    .menu-sidebar ul li {
      margin: 18px 0;
    }

    .menu-sidebar ul li a {
      display: block;
      background-color: #F7E7CE;
      color: #4B2E39;
      text-decoration: none;
      padding: 14px;
      border-radius: 25px;
      text-align: center;
      font-weight: 600;
      transition: 0.3s;
      box-shadow: 2px 2px 6px rgba(0,0,0,0.2);
      font-family: 'Poppins', sans-serif;
    }

    .menu-sidebar ul li a:hover {
      background-color: #4B2E39;
      color: #fff;
      transform: translateY(-2px);
      box-shadow: 4px 6px 12px rgba(0,0,0,0.3);
    }

    /* Active state */
    .menu-sidebar ul li a.active {
      background-color: #4B2E39;
      color: #fff;
      box-shadow: 4px 6px 12px rgba(0,0,0,0.3);
    }

    /* Push Keluar button to bottom */
    .menu-sidebar ul li:last-child {
      margin-top: auto;
    }

    /* Content area */
    .menu-content {
      flex: 1;
      border: none;
      background-color: #fff;
    }
  </style>
</head>
<body>
  <div class="menu-container">
    <!-- Left sidebar -->
    <div class="menu-sidebar">
      <h1>Pinjaman</h1>
      <ul>
        <li><a href="pinjaman_insert.php" target="menuContent">Tambah</a></li>
        <li><a href="pinjaman_update.php" target="menuContent">Kemaskini</a></li>
        <li><a href="pinjaman_delete.php" target="menuContent">Padam</a></li>
        <li><a href="pinjaman_senarai.php" target="menuContent">Senarai</a></li>
        <li><a href="utama.php" target="_top">Keluar</a></li>
      </ul>
    </div>

    <!-- Right content area -->
     <iframe class="menu-content" name="menuContent" src="home.html"></iframe>
  </div>

  <!-- Script to handle active state -->
  <script>
    const links = document.querySelectorAll('.menu-sidebar ul li a');
    links.forEach(link => {
      link.addEventListener('click', function() {
        links.forEach(l => l.classList.remove('active'));
        this.classList.add('active');
      });
    });
  </script>
</body>
</html>
