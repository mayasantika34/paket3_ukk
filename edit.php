<?php
include 'koneksi.php';
session_start();

$id = $_GET['id'];

// ambil data
$data = mysqli_fetch_array(mysqli_query($koneksi,"
SELECT * FROM input_aspirasi 
WHERE id_pelaporan='$id' AND nis='$_SESSION[nis]'
"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Pengaduan</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="vh-100 d-flex justify-content-center align-items-center">
    <div class="col-md-6 bg-white p-4 rounded-4 shadow-sm">

        <h4 class="text-center mb-3">✏ Edit Pengaduan</h4>
        <p class="text-center text-muted">Perbaiki data pengaduan kamu</p>
        <hr>

        <form method="post">

            <div class="mb-3">
                <label class="form-label">Lokasi</label>
                <textarea name="lokasi" class="form-control" required><?= $data['lokasi'] ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="ket" class="form-control" required><?= $data['ket'] ?></textarea>
            </div>

            <button type="submit" name="update" class="btn btn-success w-100">
                💾 Simpan Perubahan
            </button>

            <a href="data-pengaduan.php" class="btn btn-secondary w-100 mt-2">
                ⬅ Kembali
            </a>

        </form>
    </div>
</div>

</body>
</html>

<?php
if(isset($_POST['update'])){
    $lokasi = $_POST['lokasi'];
    $ket = $_POST['ket'];

    mysqli_query($koneksi,"
    UPDATE input_aspirasi 
    SET lokasi='$lokasi', ket='$ket'
    WHERE id_pelaporan='$id' AND nis='$_SESSION[nis]'
    ");

    echo "<script>
        alert('✅ Data berhasil diupdate');
        window.location='data-pengaduan.php';
    </script>";
}
?>