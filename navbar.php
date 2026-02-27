<?php 
if(session_status () === PHP_SESSION_NONE){
    session_start();
}

?>
<div class="navbar">
<div class="navbar-left">
    <h2>FIX-IN</h2>
</div>

<div class="navbar-right">
    <span>
        <?php echo $_SESSION['nama'];?> - (<?php echo $_SESSION['username']; ?>)
</span>
<?php if($_SESSION['role'] == "siswa"){?> 
    <a href="ganti_password.php">Ganti password</a>
<?php } ?>  
    <a href="/UJIKOM_SHAUMI_12RPL1/logout.php">Logout</a>
</div>
</div>