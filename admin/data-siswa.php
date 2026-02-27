<?php
include '../koneksi.php';
include '../navbar.php';


//tambah
if(isset($_POST['tambah'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $role = 'siswa';

    mysqli_query($koneksi, "
        INSERT INTO user (username, password, nama, kelas, role)
        VALUES ('$username', '$password', '$nama', '$kelas', '$role')
    ");

    header("Location: data-siswa.php");
    exit;
}

//update
if(isset($_POST['update'])){
    $id       = $_POST['id'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $nama     = $_POST['nama'];
    $kelas    = $_POST['kelas'];

    mysqli_query($koneksi, "
        UPDATE user 
        SET username='$username',
            password='$password',
            nama='$nama',
            kelas='$kelas'
        WHERE id='$id'
    ");

    header("Location: data-siswa.php");
    exit;
}

//hapus
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];

    mysqli_query($koneksi, "DELETE FROM user WHERE id='$id'");

    header("Location: data-siswa.php");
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

    /* .buttonG{
        margin-top: 20px;
        display: flex;
        gap: 10px;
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
    .form-group{
        display: flex;
        flex-direction: column;
    }
    .form-grid{
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 5px;
        margin-top: 10px;
    }
</style>

<div class="container">

<div class="card">
    <h2>Data Siswa</h2>

<!-- form edit/tambah -->
<?php
$edit_mode = false;
$username = "";
$password = "";
$nama = "";
$kelas = "";
$id = "";

if(isset($_GET['edit'])){
    $edit_mode = true;
    $id = $_GET['edit'];

    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE id='$id'");
    $data = mysqli_fetch_assoc($query);

    $username = $data['username'];
    $password = $data['password'];
    $nama = $data['nama'];
    $kelas = $data['kelas'];
}
?>

<form method="POST">
<div class="form-grid">
    <input type="hidden" name="id" value="<?= $id ?>">
<div class="form-group">
    <label>Nama:</label><br>
    <input type="text" name="nama" value="<?= $nama ?>" required>
</div>

<div class="form-group">
    <label>Kelas:</label><br>
    <input type="text" name="kelas" value="<?= $kelas ?>" required>
</div>

<div class="form-group">
    <label>Username:</label><br>
    <input type="text" name="username" value="<?= $username ?>" required>
</div>

<div class="form-group">
    <label>Password:</label><br>

    <input type="text" name="password" value="<?= $password ?>" required>
</div>
</div>

<br>
<div class="buttonG">
    <?php if($edit_mode): ?>
        <button type="submit" name="update">Update</button>
        <a href="data-siswa.php">Batal</a>
    <?php else: ?>
        <button type="submit" name="tambah">Tambah</button>
        <a href="admin.php">Kembali</a>
    <?php endif; ?>
    </div>
</div>
</form>
</div>
</div>

<hr>

<!-- TABEL DATA -->
 <div class="table-card">
<table border="1" cellpadding="10" cellspacing="0">
<tr>
    <th>No</th>
    <th>Username</th>
    <th>Password</th>
    <th>Nama</th>
    <th>Kelas</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
$data = mysqli_query($koneksi, "SELECT * FROM user WHERE role='siswa'");

while($row = mysqli_fetch_assoc($data)){
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['username'] ?></td>
    <td><?= $row['password'] ?></td>
    <td><?= $row['nama'] ?></td>
    <td><?= $row['kelas'] ?></td>
    <td>
        <a href="data-siswa.php?edit=<?= $row['id'] ?>">Edit</a> 
        <a href="?hapus=<?= $row['id'] ?>" 
           onclick="return confirm('Yakin mau hapus?')">
           Hapus
        </a>
        
    </td>
</tr>
<?php } ?>
</table>
</div>