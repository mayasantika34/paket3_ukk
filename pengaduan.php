<?php
include 'akses.php';
include '../koneksi.php';

function status($status){
    $status = strtolower($status);

    if($status == "menunggu"){
        return "<span class='badge bg-warning'>⌚ Menunggu</span>";
    }elseif($status == "proses"){
        return "<span class='badge bg-info'>🔁 Proses</span>";
    }else{
        return "<span class='badge bg-success'>✅ Selesai</span>";
    }
}
?>
<h4 class="text-center">Daftar Pengaduan</h4>
<table class="table table-bordered table-striped">
    <tr class="fw-bold">
        <td> No </td>
        <td> NIS </td>
        <td> Kelas </td>
        <td> Kategori </td>
        <td> Keterangan </td>
        <td> Status </td>
        <td> Tanggapi </td>
    </tr>
    <?php
    $no = 1;
    $sql = "SELECT * FROM input_aspirasi
JOIN kategori ON kategori.id_kategori = input_aspirasi.id_kategori
JOIN aspirasi ON aspirasi.id_pelaporan = input_aspirasi.id_pelaporan";
    $data = mysqli_query($koneksi, $sql);
    foreach($data as $pengaduan){ ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $pengaduan['nis'] ?></td>
            <?php
            $pilih_kelas = mysqli_query($koneksi,"SELECT * FROM siswa WHERE nis='$pengaduan[nis]'");
            $data_kelas = mysqli_fetch_array($pilih_kelas);
            ?>
            <td><?= $data_kelas['kelas'] ?></td>
            <td><?= $pengaduan['ket_kategori'] ?></td>
            <td><?= $pengaduan['ket'] ?></td>
            <td><?= status($pengaduan['status']) ?></td>
            <td>
                <?php $cek = ($pengaduan['status']=="Selesai")?'disabled':''; ?>
                <a href="?page=tanggapi&id=<?= $pengaduan['id_pelaporan'] ?>" class="btn btn-primary <?= $cek ?>">
                    🔁 Tanggapi
                </a>
            </td>
        </tr>
        <?php } ?>
</table>