<?php

session_start();

if(!isset($_SESSION['login'])){

    header("Location: login.php");

}

include 'config/koneksi.php';

$sql = "
SELECT total_jadwal_dosen(1) as total
FROM dual
";

$parse = oci_parse($conn,$sql);

oci_execute($parse);

$data = oci_fetch_array($parse);

?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background-color: #FFF8E7;
}

.navbar{
    background-color: #800000;
}

.card{
    border-radius: 20px;
}

.btn-maroon{
    background-color: #800000;
    color: white;
}

.btn-maroon:hover{
    background-color: #660000;
    color: white;
}

.judul{
    color: #800000;
    font-weight: bold;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark">

<div class="container">

<a class="navbar-brand fw-bold" href="#">
Sistem Penjadwalan Kuliah
</a>

<a href="logout.php" class="btn btn-light">
Logout
</a>

</div>

</nav>

<div class="container mt-5">

<h2 class="judul mb-4">
Dashboard
</h2>

<div class="row">

<div class="col-md-3 mb-4">

<div class="card shadow border-0">

<div class="card-body text-center">

<h5>Data Dosen</h5>

<a href="dosen/index.php"
class="btn btn-maroon">

Masuk

</a>

</div>

</div>

</div>

<div class="col-md-3 mb-4">

<div class="card shadow border-0">

<div class="card-body text-center">

<h5>Mata Kuliah</h5>

<a href="matakuliah/index.php"
class="btn btn-maroon">

Masuk

</a>

</div>

</div>

</div>

<div class="col-md-3 mb-4">

<div class="card shadow border-0">

<div class="card-body text-center">

<h5>Ruang</h5>

<a href="ruang/index.php"
class="btn btn-maroon">

Masuk

</a>

</div>

</div>

</div>

<div class="col-md-3 mb-4">

<div class="card shadow border-0">

<div class="card-body text-center">

<h5>Jadwal</h5>

<a href="jadwal/index.php"
class="btn btn-maroon">

Masuk

</a>

</div>

</div>

</div>

</div>

<div class="card shadow border-0 mt-4">

<div class="card-body">

<h4 class="judul">
Total Jadwal Dosen ID 1 :
<?php echo $data['TOTAL']; ?>
</h4>

</div>

</div>

<div class="card shadow border-0 mt-4">

<div class="card-body">

<h4 class="judul">
Laporan Jadwal
</h4>

<a href="laporan/index.php"
class="btn btn-maroon">

Lihat Laporan

</a>

</div>

</div>

</div>

</body>
</html>