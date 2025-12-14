<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:../login.php?error=Akses ditolak!");
    exit;
}

$ambil_pesan = mysqli_query($koneksi, "SELECT * FROM kontak ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Pesan Kontak - JOGJAVA Admin</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f5;
        }

        .menu-samping {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background-color: #a47912;
            padding: 30px 0;
        }

        .menu-samping h2 {
            color: white;
            text-align: center;
            margin-bottom: 40px;
            font-size: 24px;
        }

        .menu-samping a {
            display: block;
            padding: 15px 30px;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
        }

        .menu-samping a:hover,
        .menu-samping a.aktif {
            background-color: rgba(255,255,255,0.2);
            border-left: 4px solid white;
        }

        .isi-konten {
            margin-left: 250px;
            padding: 30px;
        }

        .kepala-halaman {
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .kepala-halaman h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 5px;
        }

        .kepala-halaman p {
            color: #666;
            font-size: 14px;
        }

        .wadah-tabel {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #a47912;
            color: white;
            font-weight: 600;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        .tombol {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-family: 'Poppins';
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
            font-size: 12px;
        }

        .tombol-merah {
            background-color: #dc3545;
            color: white;
        }

        .tombol-merah:hover {
            background-color: #c82333;
        }

        .tombol-biru {
            background-color: #17a2b8;
            color: white;
        }

        .tombol-biru:hover {
            background-color: #138496;
        }

        .kosong-data {
            text-align: center;
            padding: 50px;
            color: #999;
        }

        .kosong-data i {
            font-size: 60px;
            margin-bottom: 20px;
            color: #ddd;
        }

        .pesan-sukses {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .jendela-popup {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .isi-popup {
            background-color: white;
            margin: 10% auto;
            padding: 30px;
            border-radius: 10px;
            width: 80%;
            max-width: 600px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
        }

        .kepala-popup {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #a47912;
        }

        .kepala-popup h2 {
            color: #a47912;
            font-size: 24px;
        }

        .tutup {
            font-size: 30px;
            cursor: pointer;
            color: #999;
        }

        .tutup:hover {
            color: #333;
        }

        .badan-popup {
            line-height: 1.8;
        }

        .badan-popup p {
            margin-bottom: 15px;
        }

        .badan-popup strong {
            color: #a47912;
        }
    </style>
</head>
<body>
    <div class="menu-samping">
        <h2>JOGJAVA ADMIN</h2>
        <a href="dashboard.php"><i class="fa fa-home"></i> Dashboard</a>
        <a href="kelola_wisata.php"><i class="fa fa-map-marked-alt"></i> Kelola Wisata</a>
        <a href="pesan_kontak.php" class="aktif"><i class="fa fa-envelope"></i> Pesan Kontak</a>
        <a href="../logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="isi-konten">
        <div class="kepala-halaman">
            <h1>Pesan Kontak dari Pengunjung</h1>
            <p>Daftar kritik dan saran yang dikirim melalui form kontak</p>
        </div>

        <?php if(isset($_GET['success'])): ?>
            <div class="pesan-sukses">
                <?php echo $_GET['success']; ?>
            </div>
        <?php endif; ?>

        <div class="wadah-tabel">
            <?php if(mysqli_num_rows($ambil_pesan) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Pesan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $nomor = 1;
                        while($data = mysqli_fetch_assoc($ambil_pesan)): 
                        ?>
                            <tr>
                                <td><?php echo $nomor++; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($data['created_at'])); ?></td>
                                <td><?php echo $data['nama']; ?></td>
                                <td><?php echo $data['email']; ?></td>
                                <td>
                                    <?php 
                                    $isi_pesan = $data['pesan'];
                                    echo strlen($isi_pesan) > 50 ? substr($isi_pesan, 0, 50) . '...' : $isi_pesan;
                                    ?>
                                </td>
                                <td>
                                    <button class="tombol tombol-biru" onclick="tampilDetail(<?php echo $data['id_kontak']; ?>, '<?php echo addslashes($data['nama']); ?>', '<?php echo addslashes($data['email']); ?>', '<?php echo addslashes($data['pesan']); ?>', '<?php echo date('d/m/Y H:i', strtotime($data['created_at'])); ?>')">
                                        <i class="fa fa-eye"></i> Detail
                                    </button>
                                    <a href="hapus_pesan.php?id=<?php echo $data['id_kontak']; ?>" class="tombol tombol-merah" onclick="return confirm('Yakin ingin menghapus pesan ini?')">
                                        <i class="fa fa-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="kosong-data">
                    <i class="fa fa-inbox"></i>
                    <p>Belum ada pesan kontak</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div id="popupDetail" class="jendela-popup">
        <div class="isi-popup">
            <div class="kepala-popup">
                <h2>Detail Pesan</h2>
                <span class="tutup" onclick="tutupPopup()">&times;</span>
            </div>
            <div class="badan-popup">
                <p><strong>Tanggal:</strong> <span id="popupTanggal"></span></p>
                <p><strong>Nama:</strong> <span id="popupNama"></span></p>
                <p><strong>Email:</strong> <span id="popupEmail"></span></p>
                <p><strong>Pesan:</strong></p>
                <p id="popupPesan" style="background: #f5f5f5; padding: 15px; border-radius: 8px; white-space: pre-wrap;"></p>
            </div>
        </div>
    </div>

    <script>
        function tampilDetail(id, nama, email, pesan, tanggal) {
            document.getElementById('popupTanggal').innerText = tanggal;
            document.getElementById('popupNama').innerText = nama;
            document.getElementById('popupEmail').innerText = email;
            document.getElementById('popupPesan').innerText = pesan;
            document.getElementById('popupDetail').style.display = 'block';
        }

        function tutupPopup() {
            document.getElementById('popupDetail').style.display = 'none';
        }

        window.onclick = function(event) {
            const popup = document.getElementById('popupDetail');
            if (event.target == popup) {
                popup.style.display = 'none';
            }
        }
    </script>
</body>
</html>