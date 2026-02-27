<?php
include 'koneksi.php';
include 'navbar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa</title>
    <style>
        body{
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background-color: #e6e2df;
        }

        .container{
            width: 60%;
            margin: 50px auto;
        }

        .btn-kembali{
            display: inline-block;
            background-color: #8c6b5c;
            color: white;
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
            margin-bottom: 20px;
        }

        .form-wrap{
            background: #ffffff;
            padding: 30px;
            border-radius: 15px;
            border: 2px solid #8c7b72;
        }
        .form-box{
            background-color: #f2f2f2;
            padding: 30px;
            border-radius: 15px;
            border: 2px solid #8c7b72;
        }

        .form-group{
            margin-bottom: 20px;
        }

        label{
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        input, select, textarea{
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        textarea{
            height: 100px;
            resize: vertical;
        }

        button{
            background-color: #8c6b5c;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover{
            background-color: #6f5448;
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
    
    <div class="container">
        <div class="form-wrap">
        <h2 style="margin-bottom: 20px; margin-left:38%;">Form Pengaduan</h2>
    
        
    <form action="pengaduan_siswa.php" method="POST">
        <div class="form_pengaduan">
            <label>Kategori</label><br>
            <select name="id_kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <?php 
                $query = mysqli_query($koneksi, "SELECT * FROM kategori");
                while ($data = mysqli_fetch_assoc($query)) { 
                ?>
                    <option value="<?= $data['id_kategori']; ?>">
                        <?= $data['nama_kategori']; ?>
                    </option>
                <?php } ?>
            </select><br></div>

            <div>
                <label>Lokasi</label><br>
                <input type="text" name="lokasi"><br>
            </div>

            <div>
            <label>Keterangan</label><br>
            <input type="text" name="keterangan"><br>
        </div>

            <!-- <div>        
            <label>Tanggal</label><br>
            <input type="date" name="tanggal" required><br>
        </div> -->
</div>
            <button type="submit" name="kirim">Kirim Pengaduan</button>
                <button type="button" onclick="window.location.href='siswa.php'">
                    Kembali
                </button>
            
        
    </form>
    </div>
</body>
</html>