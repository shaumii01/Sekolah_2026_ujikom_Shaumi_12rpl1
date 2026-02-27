<?php 
session_start();
include 'koneksi.php';
include 'navbar.php';

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'siswa'){
    echo "Akses di tolak. <a href='index.html'>Login</a>";
    exit;
}


$id = $_SESSION['id'];

//logika ganti pw
if(isset($_POST['ganti_password'])) {
    $password_baru = $_POST['password_baru'];
    $password_konfirm = $_POST['password_konfirm'];

    //cek field pw baru terisi atau tidak
    if(!empty($password_baru)) {
        //cek kesamaan dngn pw baru
        if($password_baru === $password_konfirm) {
            $query_update = mysqli_query($koneksi, "UPDATE user SET password = '$password_baru' 
                                                    WHERE id = '$id'");

        if($query_update) {
            echo "<script>alert('Password berhasil diubah!'); window.location='siswa.php';</script>";
        } else{
            echo "<script>alert('Password gagal diubah!');</script>";
        } 
    } else{
            echo "<script>alert('Kolom tidak boleh kosong!');</script>";
        }
    }
}
?>
    <style>
        body{
            margin: 0;
            background: #e7dfd7;
        }
        .card {
            background-color: #fff;
            margin: 60px auto;
            padding: 30px;
            border-radius: 15px;
            width: 320px;
            box-shadow: 0 8px 25px rgba(140, 107, 92, 0.15);
            border: 2px solid #8c6b5c;
        }
        
        .card h2 {
            color: #8c6b5c;
            margin-bottom: 15px;
            text-align: center;
        }
        
        .card p {
            color: #666;
            margin-bottom: 20px;
            text-align: center;
            font-size: 0.9em;
        }
        
        input[type="text"], 
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
        }
        
        input[type="text"]:focus, 
        input[type="password"]:focus {
            border: 1px solid #8c6b5c;
            box-shadow: 0 0 5px rgba(140, 107, 92, 0.4);
            outline: none;
        }
        
        button {
            width: 100%;
            padding: 12px;
            background-color: #8c6b5c;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            cursor: pointer;
            margin-top: 10px;
        }
        
        button:hover {
            background-color: #6f5447;
        }

          .navbar{
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #bca79b;
            padding: 15px 30px;
            border-bottom: 3px solid #8c7b72;
        }

        .navbar h2{
            margin: 0;

        }

        .navbar-right a{
            margin-left: 15px;
            text-decoration: none;
            padding: 6px 12px;
            background-color: white;
            border-radius: 8px;
            color: black;
            font-size: 14px;
        }
  </style>
<div class="card-wrap">
<div class="card">
<h2>Ganti Password</h2>
<p>Silahkan masukan password baru anda</p>
<form action="ganti_password.php" method="POST">
  <label>Password Baru</label><br>
            <input type="text" name="password_baru" required><br>
            <label>Password Konfirmasi</label><br>
            <input type="text" name="password_konfirm" required><br>

            <button type="submit" name="ganti_password">Ganti</button>
            <button type="button" onclick="window.location.href='siswa.php'">Kembali</button>
</form>
</div>
</div>