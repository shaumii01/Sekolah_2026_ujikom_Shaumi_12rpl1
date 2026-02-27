<?php
include 'koneksi.php';
include 'navbar.php';

$query = mysqli_query($koneksi, "SELECT pengaduan.*, kategori.nama_kategori
                                        FROM pengaduan
                                        LEFT JOIN kategori
                                        ON pengaduan.id_kategori = kategori.id_kategori");
?>

<!-- jQuery -->
 <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
 <!-- DataTables CSS -->
 <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
 <style>
    body{
        font-family: Arial, Helvetica, sans-serif;
        background-color: #e6e2df;
    }

    .wrap{
        width: 85%;
        margin: 50px auto;
        background: #d9d9d9;
        padding: 25px;
        border-radius: 12px;
    }

    h1{
        margin-top: 10px;
        margin-left: 38%;
        color: #5c4033;
    }

    a{
        background: #8c6b5c;
        color: white;
        padding: 6px 12px;
        border-radius: 5px;
        text-decoration: none;
    }

    table.dataTable thead{
        background: #6f4e37;
        color: white;
    }
     table.dataTable {
    border-collapse: collapse;
    width: 100%;
    }

    table.dataTable tbody tr {
    background-color: #f9f9f9;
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
 <!-- DataTables JS -->
 <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

 <script>
     $(document).ready(function() {
         $('#datatable').DataTable({
             "language": {
                 "search": "Cari:",
                 "lengthMenu": "Tampilkan _MENU_ data",
                 "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                 "paginate": {
                     "next": "Selanjutnya",
                     "previous": "Sebelumnya"
                 }
             }
         });
     });
 </script>

      
    </div class="wrap">
    <h1>Data Pengaduan</h1>
    <table id="datatable" border="1">
        <thead>
            <th>No</th>
            <th>Tanggal</th>
            <th>Username</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th>Keterangan</th>
            <th>Status</th>
            <th>Feedback</th>
            <th>Detail</Details></th>
        </thead>
        <?php include 'koneksi.php'; $no = 1;
        $query = mysqli_query($koneksi, "SELECT pengaduan.*, kategori.nama_kategori, user.username
                                            FROM pengaduan
                                            LEFT JOIN kategori ON
                                            pengaduan.id_kategori = kategori.id_kategori
                                            LEFT JOIN user ON pengaduan.iduser = user.id");
        while ($data = mysqli_fetch_assoc($query)) {
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= date('d-m-Y', strtotime($data['tanggal'])) ?></td>
                <td><?= $data['username'] ?></td>
                <td><?= $data['nama_kategori'] ?></td>
                <td><?= $data['lokasi'] ?></td>
                <td><?= $data['keterangan'] ?></td>
                <td><?= $data['status'] ?></td>
                <td><?= $data['feedback'] ?></td>
                 <td><a href="detail_aspirasi.php?id=<?= $data['id_pengaduan']; ?>">Detail</a></td>
    </tr>
            </tr>
        <?php } ?>
    </table>
    <a href="siswa.php">⬅ Kembali</a>
    <a href="form_pengaduan.php">+ Buat Pengaduan</a>
</body>
</html>