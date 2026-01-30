<?php 
include("sambungan.php"); 
include("check_session.php"); 

$isAdmin = ($_SESSION['status'] === "ADMIN");

if ($isAdmin && isset($_POST['delete'])) {
    $staff_id = $_POST['staff_id'];

    $sql = "DELETE FROM staff WHERE staff_id='$staff_id'";
    $result = mysqli_query($sambungan, $sql);

    if ($result) {
        echo "<script>alert('Staff berjaya dipadam!'); window.location='staff_senarai.php';</script>";
    } else {
        echo "<script>alert('Staff gagal dipadam!'); window.location='staff_delete.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Padam Staff</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="form.css"> <!-- reuse CRUD design -->
</head>
<body>
  <div class="form-box">
    <div class="form-header"> Padam Staff </div>
    <form action="staff_delete.php" method="post">
      <label for="staff_id">ID Staff</label>
      <input type="text" id="staff_id" name="staff_id" placeholder="Masukkan ID Staff untuk dipadam" required <?php if(!$isAdmin) echo "disabled"; ?>>

      <?php if($isAdmin) { ?>
        <button type="submit" name="delete">Padam</button>
      <?php } else { ?>
        <p style="color:red; font-weight:bold; margin-top:15px;">Hanya ADMIN boleh memadam staff.</p>
      <?php } ?>
    </form>
  </div>
</body>
</html>