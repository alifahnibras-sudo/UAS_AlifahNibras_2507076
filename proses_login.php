<?php

session_start();

include 'config/koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = "
SELECT * FROM users
WHERE username='$username'
AND password='$password'
";

$parse = oci_parse($conn,$query);

oci_execute($parse);

$data = oci_fetch_array($parse);

if($data){

    $_SESSION['login'] = true;

    header("Location: dashboard.php");

}else{

    echo "Login gagal";
}

?>