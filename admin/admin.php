<?php 
include '../auth.php';
include '../navbar.php'; //untuk nampilkan navbar
if ($_SESSION['role'] != 'admin') {
echo "Anda tidak memiliki akses ke halaman ini!";
exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Admin</title>
    <style>
body {
    background-color: #e6e6e6;
    font-family: Arial, sans-serif;
}

.wrap{
    width: 85%;
    margin: 40px auto;
    background: #f2f2f2;
    padding: 40px;
    border-radius: 25px;
    width: 70%;
    border: 2px solid #8c7b72; 
    text-align: center;
}

.menu {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    align-items: stretch;
}

.card {
    background-color: #c9b2a6;
    padding: 30px;
    border-radius: 25px;
    box-shadow: 4px 6px 10px rgba(0,0,0,0.15);
    transition: 0.3s;
    border: 2px solid #8c7b72;
}

.card p{
    font-size: 14px;
    margin-bottom: 20px;
}

.btn {
    display: inline-block;
    padding: 8px 18px;
    background: #eee;
    border-radius: 10px;
    text-decoration: none;
    color: black;
    font-weight: bold;
    transition: 0.3s;
}

.btn:hover{
    background: #ddd;
}
.card:hover {
    background-color: #bfa79b;
    transform: scale(1.05);
}

.card:nth-child(3) {
    grid-column: 1 / span 2;
    width: 42%;
    margin: 0 auto;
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
</head>
<body>
    <div class="wrap">
    <h1 style="margin-bottom: 40px; text-align: start;">Selamat Datang, <?php echo $_SESSION['nama']; ?></h1> 

    <div class="menu">
         <div class="card">
       <h3>Data Pengaduan</h3>
       <p>Data seluruh pengaduan siswa</p>
       <a href="data_pengaduan.php" class="btn">
            Data Pengaduan
       </a>
    </div>

         <div class="card">
       <h3>Data Siswa</h3>
       <p>Data siswa/siswi yang sudah terdaftar</p>
       <a href="data-siswa.php" class="btn">
            Data Siswa
       </a>
    </div>

         <div class="card">
       <h3>Data Kategori</h3>
       <p>Data kategori yang sudah terdaftar</p>
       <a href="data-kategori.php" class="btn">
            Data Kategori
       </a>
    </div>

    </div>
</div>
</div>
</body>
</html>