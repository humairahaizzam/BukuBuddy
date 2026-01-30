<?php
include("sambungan.php");
include("check_session.php");

if ($_SESSION['status'] != "ADMIN") {
    echo "<script>alert('Akses ditolak.'); window.location='utama.php';</script>";
    exit();
}

$id = $_GET['id'];
$action = $_GET['action'];

if ($action == "approve") {
    $sql = "UPDATE staff SET approved='APPROVED' WHERE staff_id='$id'";
    mysqli_query($sambungan, $sql);
    echo "<script>alert('Akaun $id telah diluluskan sebagai ADMIN.'); window.location='staff_approve.php';</script>";
} elseif ($action == "reject") {
    $sql = "DELETE FROM staff WHERE staff_id='$id'";
    mysqli_query($sambungan, $sql);
    echo "<script>alert('Permintaan $id telah ditolak dan dipadam.'); window.location='staff_approve.php';</script>";
}
?>