<?php
session_start();
if($_SESSION['login']==false){
    $_SESSION['error'] = "❌ Maaf anda harus login dulu";
    header('Location:../login-admin.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>dashboard Admin</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .nav-link{
            background-color: cadetblue;
            margin-right: 10px;
            margin-left: 10px;
            color: white !important;
            border-radius:10px;
        }
        </style>
</head>
<body>
    <nav class="navbar navbar-expand-sm navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand text-muted fw-bold" href="#">Aplikasi Pengaduan Sarana Sekolah</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarID"
                aria-controls="navbarID" aria-expanded= "false" aria-label="Toggle navigation">
                <span class="navbar-togger-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarID">
                <div class="navbar-nav">
                    <a class= "nav-link" href="dashboard.php">
                        <i class= "fa-solid fa-house"></i> Home
                    </a>
                    <a class= "nav-link" href="?page=kategori">
                        <i class= "fa-solid fa-tags"></i> Kategori Pengaduan
                    </a>
                     <a class= "nav-link" href="?page=pengaduan">
                        <i class= "fa-solid fa-comments"></i> Pengaduan
                    </a>
                     <a class= "nav-link" href="logout.php">
                        <i class= "fa-solid fa-right-from-bracket"></i> Logout
                    </a>
            </div>
        </div>
     </div>
 </nav>

 <div class="container borderd shadow-lg w-100 p-5 mt-5 rounded-3">
    <?php
    $page = isset($_GET['page'])?$_GET['page']:'';
    if(file_exists($page.".php")){
        include $page.".php";
    }else{ ?>
         <h4>Selamat Datang Admin 👋😊 </h4>
         <p class="text-muted fst-italic">
            Aplikasi ini mendukung proses pencatatan, verifikasi, dan tindak lanjut laporan sarana dan prasarana sekolah secara efektif dan terorganisir.
         </p>
         <?php } ?>
</body>
</html>