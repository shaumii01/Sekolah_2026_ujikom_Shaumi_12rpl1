<?php
include '../koneksi.php';
include '../navbar.php'; 

if(!isset($_GET['id'])) {
    echo "ID Pengaduan tidak ditemukan!";
    exit;
}

$id = $_GET['id'];

if(isset($_POST['simpan'])) {
    $status = $_POST['status'];
    $feedback = $_POST['feedback'];

    mysqli_query($koneksi, "UPDATE pengaduan
                            SET status='$status', feedback='$feedback'
                            WHERE id_pengaduan='$id'");

    header("Location: data_pengaduan.php");
    exit;
}

$query = mysqli_query($koneksi, "SELECT pengaduan.*, kategori.nama_kategori, user.nama, user.kelas
                                FROM pengaduan
                                LEFT JOIN kategori
                                ON pengaduan.id_kategori = kategori.id_kategori
                                LEFT JOIN user
                                ON pengaduan.iduser = user.id
                                WHERE pengaduan.id_pengaduan = '$id'");

$data = mysqli_fetch_assoc($query);

if(!$data) {
    echo "Data pengaduan tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengaduan</title>
    <style>
        body{
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #e6e2df;
        }
        .card-wrap{
            width: 85%;
            margin: 40px auto;
            background: #f2f2f2;
            padding: 40px;
            border-radius: 25px;
        }
        h1{
            text-align: center;
            margin-bottom: 30px;
        }
        .card{
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px 40px;
        }
        .card-group label{
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .card-group input,
        .card-group select,
        .card-group textarea{
            width: 100%;
            padding: 8px 12px;
            border-radius: 12px;
            border: 1px solid #aaa;
            background: #e9ecef;
        }
        textarea{
            height: 100px;
            resize: none;
        }
        .btn{
            padding: 8px 18px;
            border: none;
            border-radius: 10px;
            background: #c9b2a6;
            cursor: pointer;
            font-weight: bold;
            margin-right: 10px;
        }
        .btn:hover{
            background: #bfa79b;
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
    <div class="card-wrap">
    <h1>Detail Pengaduan</h1>

    <form method="post">

    <div class="card">
        
            <div class="card-group">
                <label>ID</label>
                <input type="text" value="<?= $data['id_pengaduan'] ?>" readonly>
            </div>

            <div class="card-group">
                <label>Nama</label>
                <input type="text" value="<?= $data['nama'] ?>" readonly>
            </div>

            <div class="card-group">
                <label>Kelas</label>
                <input type="text" value="<?= $data['kelas'] ?>" readonly >
            </div>

            <div class="card-group">
                <label>Kategori</label>
                <input type="text" value= "<?= $data['nama_kategori'] ?>" readolny>
            </div>

            <div class="card-group">
                <label>Lokasi</label>
                <input type="text" value="<?= $data['lokasi'] ?>" readonly>
            </div>

               <div class="card-group">
                <label>Keterangan</label>
                <input type="text" value="<?= $data['keterangan'] ?>" readonly>
            </div>

            <div class="card-group">
                <label>Status</label>
                    <select name="status">
                        <option value="Menunggu">Menunggu</option>
                        <option value="Proses"> Proses</option>
                        <option value="Selesai"> Selesai</option>
                        <option value="Batal">Batal</option>
                    </select>
            </div>

            <div class="card-group">
                <label>Feedback Admin</label>
                    <textarea name="feedback" rows="4" cols="40"><?= $data['feedback'] ?></textarea>
            </div>
        </div>
        <br>
        <button type="submit" name="simpan" class="btn">Simpan Perubahan</button>
        <button type="button" class="btn" onclick="window.location.href='data_pengaduan.php'">Kembali</button>
    </form>
</div>
</body>
</html>