<?php 
session_start();
include 'koneksi.php';

if(!isset($_SESSION['id'])) {
    die("User belum login. Silahkan login dahulu");
}

if(isset($_POST['id_kategori'])) {
    $iduser = $_SESSION['id'];
    $kategori = $_POST['id_kategori'];
    $lokasi = $_POST['lokasi'];
    $keterangan = $_POST['keterangan'];
    $tanggal = $_POST['tanggal'];


    $query = mysqli_query($koneksi, "INSERT INTO pengaduan (`iduser`, `id_kategori`, `lokasi`, `keterangan`, `status`, `tanggal`)
                                    VALUES ('$iduser', '$kategori', '$lokasi', '$keterangan', 'Menunggu', '$tanggal')");

if($query){
    header("Location: data_aspirasi.php");
    exit();
}
else {
    echo mysqli_error($koneksi);
}

}
?>