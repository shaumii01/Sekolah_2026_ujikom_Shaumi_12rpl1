<?php
    session_start();
    include 'koneksi.php';

    $username = $_POST['username'];
    $password = $_POST['password'];
    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password'");
    $data = mysqli_fetch_assoc($query);
    
    if($data)
        {
            $_SESSION['id'] = $data['id'];
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['password'] = $data['password'];
            $_SESSION['role'] = $data['role'];

            if($data['role']=='admin')
                {
                header("Location:admin/admin.php");
                }
            elseif($data['role']=='siswa')
                {
                header("Location:siswa.php");
                }
        }
    else
        {
            echo "<script>alert('LOGIN GAGAL! Username atau password salah'); window.location='index.html';</script>";
        }
?>