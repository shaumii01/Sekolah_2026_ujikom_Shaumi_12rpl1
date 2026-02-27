<?php
include '../koneksi.php';
include '../navbar.php';

//tambah
if(isset($_POST['tambah'])){
    $id_kategori = $_POST['id_kategori'];
    $nama_kategori = $_POST['nama_kategori'];

    mysqli_query($koneksi, "
        INSERT INTO kategori (id_kategori, nama_kategori)
        VALUES ('$id_kategori', '$nama_kategori')
    ");

    header("Location: data-kategori.php");
    exit;
}

// update
if(isset($_POST['update'])){
    $id_kategori = $_POST['id'];
    $nama_kategori = $_POST['nama_kategori'];

    mysqli_query($koneksi, "
        UPDATE kategori 
        SET nama_kategori='$nama_kategori'
        WHERE id_kategori='$id_kategori'
    ");

    header("Location: data-kategori.php");
    exit;
}

//hapus
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];

    mysqli_query($koneksi, "DELETE FROM kategori WHERE id_kategori='$id'");

    header("Location: data-kategori.php");
    exit;
}
?>
<style>
    body{
        font-family: Arial, Helvetica, sans-serif;
        background: #e6e2df;
    }

    .container{
        width: 80%;
        margin: 40px auto;
    }

    .card{
        /* background: #f8f8f8; */
        padding: 30px;
        border-radius: 15px;
        border: 2px solid #8c6b5c;
        margin: 30px auto;
    }
    .table-card{
        background: #fff;
        padding: 20px;
        border-radius: 15px;
    }
    input{
        padding: 8px;
        border-radius: 8px;
        border: 1px solid #ccc;
        width: 220px;
    }
    button,a{
        background: #8c6b5c;
        color: #fff;
        padding: 6px 12px;
        border: none;
        border-radius: 6px;
        text-decoration: none;
        cursor: pointer;
        margin-right: 8px;
    }
    /* .buttonG{
        background-color: #8b6b5c;
        color: white;
        padding: 8px 18px;
        border: none;
        border-radius: 6px;
        text-decoration: none;
        cursor: pointer;
        margin-right: 10px;
    } */

    .buttonG .btn:hover{
        background-color: #6f5447;
    }
    table{
        width: 100%;
        border-collapse: collapse;
    }
    th, td{
        border: 1px solid #999;
        padding: 8px;
        text-align: center;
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

<div class="container">

<div class="card">
<h2>Data Kategori</h2>

<!-- form edit/tambah -->
<?php
$edit_mode = false;
$id_kategori = "";
$nama_kategori = "";

if(isset($_GET['edit'])){
    $edit_mode = true;
    $id = $_GET['edit'];

    $query = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id_kategori='$id'");
    $data = mysqli_fetch_assoc($query);

    $id_kategori = $data['id_kategori'];
    $nama_kategori = $data['nama_kategori'];
}
?>

<form method="POST">
    <input type="hidden" name="id" value="<?= $id ?>">

    <div>
    <label>Nama Kategori:</label><br>
    <input type="text" name="nama_kategori" value="<?= $nama_kategori ?>" required>
    </div>

    <br>
    <div class="buttonG">
    <?php if($edit_mode): ?>
        <button type="submit" name="update">Update</button>
        <a href="data-kategori.php">Batal</a>
    <?php else: ?>
        <button type="submit" name="tambah">Tambah</button>
        <a href="admin.php">Kembali</a>
    <?php endif; ?>
</div>
</form>
</div>
<hr>

<!-- TABEL DATA -->
 <div class="table-card"> 
<table border="1" cellpadding="10" cellspacing="0">
<tr>
    <th>ID Kategori</th>
    <th>Nama Kategori</th>
    <th>Aksi</th>
</tr>
</div>
<?php
$no = 1;
$data = mysqli_query($koneksi, "SELECT * FROM kategori");

while($row = mysqli_fetch_assoc($data)){
?>
<tr>
    <td><?= $row['id_kategori'] ?></td>
    <td><?= $row['nama_kategori'] ?></td>
    <td>
        <a href="data-kategori.php?edit=<?= $row['id_kategori'] ?>">Edit</a> 
        <a href="?hapus=<?= $row['id_kategori'] ?>" 
           onclick="return confirm('Yakin mau hapus?')">
           Hapus
        </a>
    </td>
</tr>
<?php } ?>
</table>
