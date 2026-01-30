<?php
include("sambungan.php");
session_start();

// -------------------- HANDLE LOGIN --------------------
if (isset($_POST['login'])) {
    $userid   = $_POST['userid'];
    $password = $_POST['password'];
    $jumpa    = FALSE;

    // Only allow login if account is approved
    $sql = "SELECT * FROM staff WHERE staff_id='$userid' AND kata_laluan='$password' AND approved='APPROVED'";
    $result = mysqli_query($sambungan, $sql);

    if ($result && mysqli_num_rows($result) == 1) {
        $staff = mysqli_fetch_array($result);
        $jumpa = TRUE;
        $_SESSION['id']     = $staff['staff_id'];
        $_SESSION['nama']   = $staff['nama_pertama_staff'] . " " . $staff['nama_akhir_staff'];
        $_SESSION['status'] = $staff['status_staff'];

        // If Admin logs in, check if there are pending Admin requests
        if ($staff['status_staff'] == "ADMIN") {
            $pending = mysqli_query($sambungan, "SELECT COUNT(*) AS jumlah FROM staff WHERE status_staff='ADMIN' AND approved='PENDING'");
            $row = mysqli_fetch_array($pending);
            if ($row['jumlah'] > 0) {
                echo "<script>alert('Terdapat ".$row['jumlah']." permintaan pendaftaran ADMIN menunggu kelulusan.');</script>";
            }
        }
    }

    if ($jumpa == TRUE) {
        header("Location: utama.php"); // redirect to your main portal page
        exit();
    } else {
        echo "<script>alert('Kesalahan pada ID atau kata laluan'); window.location='login.php';</script>";
    }
}

// -------------------- HANDLE SIGNUP --------------------
if (isset($_POST['signup'])) {
    $staff_id   = $_POST['staff_id'];
    $nama_first = $_POST['nama_pertama_staff'];
    $nama_last  = $_POST['nama_akhir_staff'];
    $telefon    = $_POST['no_telefon'];
    $password   = $_POST['kata_laluan'];
    $status     = $_POST['status_staff'];

    // Validate Staff ID format: must be S followed by 3 digits
    if (!preg_match("/^S[0-9]{3}$/", $staff_id)) {
        echo "<script>alert('ID Staff mesti dalam format S001, S002, ...'); history.back();</script>";
        exit();
    }

    // Check if Staff ID already exists
    $check_sql = "SELECT * FROM staff WHERE staff_id='$staff_id'";
    $check_result = mysqli_query($sambungan, $check_sql);
    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>alert('ID Staff sudah wujud, sila guna ID lain.'); history.back();</script>";
        exit();
    }

    // If ADMIN, mark as PENDING approval
    if ($status === "ADMIN") {
        $approved = "PENDING";
    } else {
        $approved = "APPROVED"; // PUSTAKAWAN auto-approved
    }

    $sql = "INSERT INTO staff (staff_id, nama_pertama_staff, nama_akhir_staff, no_telefon, kata_laluan, status_staff, approved) 
            VALUES ('$staff_id', '$nama_first', '$nama_last', '$telefon', '$password', '$status', '$approved')";
    $result = mysqli_query($sambungan, $sql);

    if ($result) {
        if ($status === "ADMIN") {
            echo "<script>alert('Pendaftaran Admin berjaya! Akaun anda menunggu kelulusan Admin lain.'); window.location='login.php';</script>";
        } else {
            echo "<script>alert('Pendaftaran Pustakawan berjaya! Anda boleh log masuk sekarang.'); window.location='login.php';</script>";
        }
    } else {
        echo "<script>alert('Pendaftaran Staff gagal!'); history.back();</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>BukuBuddy Login/Signup</title>
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <style>
  @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap");

* { margin: 0; padding: 0; box-sizing: border-box; font-family: "Poppins", sans-serif; }
body {
  display: flex; justify-content: center; align-items: center;
  min-height: 100vh;
  background: linear-gradient(135deg, #4B2E39, #9CAF88);
}
.container {
  position: relative; width: 850px; height: 550px;
  background: #F7E7CE; margin: auto; border-radius: 30px;
  box-shadow: 0 0 30px rgba(0,0,0,0.3); overflow: hidden; display: flex;
}
.form-box {
  position: absolute; right: 0; width: 50%; height: 100%;
  background: #F7E7CE; display: flex; flex-direction: column;
  justify-content: center; padding: 40px; z-index: 1;
  transition: 0.6s ease-in-out 1.2s, visibility 0s 1s;
}
.container.active .form-box { right: 50%; }
.form-box.register { visibility: hidden; }
.container.active .form-box.register { visibility: visible; }
.form-box h1 { font-size: 32px; margin-bottom: 20px; color: #4B2E39; }
.input-box { position: relative; margin: 20px 0; }
.input-box input, .input-box select {
  width: 100%; padding: 12px 40px 12px 12px;
  background: #fff; border-radius: 8px; border: 1px solid #9CAF88;
  outline: none; font-size: 16px; color: #333;
}
.input-box i {
  position: absolute; right: 15px; top: 50%; transform: translateY(-50%);
  font-size: 20px; color: #4B2E39;
}
.name-row { display: flex; gap: 5px; }
.name-row .input-box { flex: 1; margin: 1px 0; }
.btn {
  width: 100%; height: 48px; background: #9CAF88;
  border-radius: 8px; border: none; cursor: pointer;
  font-size: 16px; color: #fff; font-weight: 600;
  transition: background-color 0.3s ease, transform 0.3s ease;
}
.btn:hover { background: #4B2E39; transform: scale(1.05); }
.social-icons { display: flex; justify-content: center; margin-top: 15px; }
.social-icons a {
  display: inline-flex; padding: 10px; border: 2px solid #9CAF88;
  border-radius: 8px; font-size: 24px; color: #4B2E39; margin: 0 8px;
  transition: all 0.3s ease;
}
.social-icons a:hover { background: #9CAF88; color: #fff; }
.toggle-box { position: absolute; width: 100%; height: 100%; }
.toggle-box::before {
  content: ""; position: absolute; left: -250%; width: 300%; height: 100%;
  background: linear-gradient(135deg, #4B2E39, #9CAF88);
  border-radius: 150px; z-index: 2; transition: 1.8s ease-in-out;
}
.container.active .toggle-box::before { left: 50%; }
.toggle-panel {
  position: absolute; width: 50%; height: 100%; color: #fff;
  display: flex; flex-direction: column; justify-content: center;
  align-items: center; z-index: 2; transition: 0.6s ease-in-out;
}
.toggle-panel.toggle-left { left: 0; transition-delay: 1.2s; }
.container.active .toggle-panel.toggle-left { left: -50%; transition-delay: 0.6s; }
.toggle-panel.toggle-right { right: -50%; transition-delay: 0.6s; }
.container.active .toggle-panel.toggle-right { right: 0; transition-delay: 1.2s; }
.toggle-panel h1 { margin-bottom: 10px; }
.toggle-panel p { margin-bottom: 20px; }
.toggle-panel .btn {
  width: 160px; height: 46px; background: transparent; border: 2px solid #fff;
}
</style>
</head>
<body>

<div class="container">
  <!-- Login Form -->
  <div class="form-box login">
    <form action="login.php" method="post">
      <h1> Log Masuk </h1>
      <div class="input-box">
        <input type="text" name="userid" placeholder="ID Staff" required>
        <i class='bx bxs-user'></i>
      </div>
      <div class="input-box">
        <input type="password" name="password" placeholder="Kata Laluan" required>
        <i class='bx bxs-lock-alt'></i>
      </div>
      <button type="submit" class="btn" name="login"> Log Masuk </button>
      <p>atau log masuk dengan platform sosial</p>
      <div class="social-icons">
        <a href="#"><i class='bx bxl-google'></i></a>
        <a href="#"><i class='bx bxl-facebook'></i></a>
        <a href="#"><i class='bx bxl-github'></i></a>
        <a href="#"><i class='bx bxl-linkedin'></i></a>
      </div>
    </form>
  </div>

  <!-- Registration Form -->
  <div class="form-box register">
    <form action="login.php" method="post">
      <h1> Daftar </h1>

      <div class="input-box">
        <input type="text" name="staff_id" placeholder="ID Staff (e.g. S001)" required>
        <i class='bx bxs-id-card'></i>
      </div>

      <div class="name-row">
        <div class="input-box">
          <input type="text" name="nama_pertama_staff" placeholder="Nama Pertama" required>
          <i class='bx bxs-user'></i>
        </div>
        <div class="input-box">
          <input type="text" name="nama_akhir_staff" placeholder="Nama Akhir" required>
          <i class='bx bxs-user'></i>
        </div>
      </div>

      <div class="input-box">
        <input type="text" name="no_telefon" placeholder="No Telefon" required>
        <i class='bx bxs-phone'></i>
      </div>

      <div class="input-box">
        <input type="password" name="kata_laluan" placeholder="Kata Laluan" required>
        <i class='bx bxs-lock-alt'></i>
      </div>

      <div class="input-box">
        <select name="status_staff" required>
          <option value="">-- Pilih Status --</option>
          <option value="ADMIN">Admin</option>
          <option value="PUSTAKAWAN">Pustakawan</option>
        </select>
      </div>

      <button type="submit" class="btn" name="signup"> Daftar </button>
    </form>
  </div>

  <!-- Toggle Panels -->
  <div class="toggle-box">
    <div class="toggle-panel toggle-left">
      <h1> Helo, Selamat Datang! </h1>
      <p> Tidak mempunyai akaun? </p>
      <button class="btn register-btn"> Daftar </button>
    </div>
    <div class="toggle-panel toggle-right">
      <h1> Selamat Kembali! </h1>
      <p> Sudah mempunyai akaun? </p>
      <button class="btn login-btn"> Log Masuk </button>
    </div>
  </div>
</div>

<script>
  const container = document.querySelector('.container');
  const registerBtns = document.querySelectorAll('.register-btn');
  const loginBtns = document.querySelectorAll('.login-btn');

  registerBtns.forEach(btn => btn.addEventListener('click', () => {
      container.classList.add('active');
  }));

  loginBtns.forEach(btn => btn.addEventListener('click', () => {
      container.classList.remove('active');
  }));
</script>

</body>
</html>