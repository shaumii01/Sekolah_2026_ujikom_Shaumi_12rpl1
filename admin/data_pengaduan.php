<?php
include '../koneksi.php';
include '../navbar.php'; //untuk nampilkan navbar
$query = mysqli_query($koneksi, "SELECT pengaduan.*, kategori.nama_kategori, user.username
                                        FROM pengaduan
                                        LEFT JOIN kategori
                                        ON pengaduan.id_kategori = kategori.id_kategori
                                        LEFT JOIN user
                                        ON pengaduan.iduser = user.id");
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
        background: #fff;
        padding: 25px;
        border-radius: 12px;
    }

    h2{
        margin-top: 0;
        color: #5c4033;
        text-align: center;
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

    table.dataTable thead {
    background: #c9b2a6; 
    color: black;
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

      
    <div class="wrap">
    <h2>Data Pengaduan</h2>
    <table id="datatable" border="1">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Username</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Keterangan</th>
                <th>Status</th>
                <th>Feedback</th>
                <th>Detail</th>
            </tr>
        </thead>
<?php 
$no="1";
while($data = mysqli_fetch_assoc($query)) { ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= date('d-m-Y', strtotime($data['tanggal']));?></td>
        <td><?= $data['username']; ?></td>
        <td><?= $data['nama_kategori'] ?></td>
        <td><?= $data['lokasi']; ?></td>
        <td><?= $data['keterangan']; ?></td>
        <td><?= $data['status']; ?></td>
        <td><?= $data['feedback']; ?></td>
        <td><a href="detail_pengaduan.php?id=<?= $data['id_pengaduan']; ?>">Detail</a></td>
    </tr>
<?php } ?>
</table>
    <a href="admin.php">Kembali</a></div>
