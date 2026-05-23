<?php

include '../config/koneksi.php';

$id_jadwal = $_POST['id_jadwal'];
$id_dosen = $_POST['id_dosen'];
$id_mk = $_POST['id_mk'];
$id_ruang = $_POST['id_ruang'];
$hari = $_POST['hari'];
$jam_mulai = $_POST['jam_mulai'];
$jam_selesai = $_POST['jam_selesai'];

$sql = "BEGIN
insert_jadwal(
    :id_jadwal,
    :id_dosen,
    :id_mk,
    :id_ruang,
    :hari,
    :jam_mulai,
    :jam_selesai
);
END;";

$stmt = oci_parse($conn, $sql);

oci_bind_by_name($stmt, ":id_jadwal", $id_jadwal);
oci_bind_by_name($stmt, ":id_dosen", $id_dosen);
oci_bind_by_name($stmt, ":id_mk", $id_mk);
oci_bind_by_name($stmt, ":id_ruang", $id_ruang);
oci_bind_by_name($stmt, ":hari", $hari);
oci_bind_by_name($stmt, ":jam_mulai", $jam_mulai);
oci_bind_by_name($stmt, ":jam_selesai", $jam_selesai);

oci_execute($stmt);

echo "Data berhasil";
?>