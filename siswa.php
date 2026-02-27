
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Siswa</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #e6e2df;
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
        .container{
            margin: 70px auto;
            width: 60%;
            background-color: #f2f2f2;
            padding: 40px;
            border-radius: 25px;
            border: 2px solid #8c7b72;
            text-align: center;
        }

        .container h2{
            margin-bottom: 40px;
            text-align: start;
        }

        .card-wrap{
            display: flex;
            justify-content: center;
            align-items: stretch;
            gap: 50px;

        }

        .card {
            background-color: #c9b2a6;
            width: 250px;
            padding: 30px;
            border-radius: 25px;
            border: 2px solid #8c7b72;
            box-shadow: 4px 6px 10px rgba(0,0,0,0.15);
            transition: 0.3s;
        }

        .card h3{
            margin-top: 0;
        }

        .card p {
            font-size: 15px;
            margin-bottom: 20px;
        }

        .card button{
            padding: 8px 15px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            background-color: white;
        }

        .card:hover {
        background-color: #bfa79b;
        transform: scale(1.05);
        }
        .card button:hover{
            background-color: #e0e0e0;
        }
</style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container">
        <h2>Selamat Datang, <?php echo $_SESSION['nama']; ?></h2> 
    
    <div class="card-wrap">
    <div class="card">
       <h3>Form Pengaduan</h3>
       <p>Laporkan kerusakan atau kebersihan di lingkungan sekolah</p>
       <a href="form_pengaduan.php">
            <button>+ Buat Pengaduan</button>
       </a>
    </div>

    <div class="card">
        <h3>Data Pengaduan</h3>
        <p>Lihat perkembangan laporan yang terkirim</p>
        <a href="data_aspirasi.php">
            <button>Data Pengaduan</button>
       </a>
    </div>
</div>
</div>
</body>
</html>