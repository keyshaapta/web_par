<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:../login.php?error=Akses ditolak!");
    exit;
}

$ambil_wisata = mysqli_query($koneksi, "SELECT * FROM wisata ORDER BY kategori, id_wisata ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Kelola Wisata - JOGJAVA</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .kepala-halaman h1 {
            color: #333;
            font-size: 28px;
        }

        .tombol {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-family: 'Poppins';
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }

        .tombol-utama {
            background-color: #a47912;
            color: white;
        }

        .tombol-utama:hover {
            background-color: #8a6510;
        }

        .tombol-merah {
            background-color: #dc3545;
            color: white;
        }

        .tombol-kuning {
            background-color: #ffc107;
            color: #333;
        }

        .tombol-kecil {
            padding: 5px 10px;
            font-size: 12px;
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
            padding: 12px;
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

        .gambar-wisata {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }

        .label {
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 12px;
            display: inline-block;
        }

        .label-pantai { background-color: #17a2b8; color: white; }
        .label-gunung { background-color: #28a745; color: white; }
        .label-budaya { background-color: #ffc107; color: #333; }
        .label-sejarah { background-color: #6c757d; color: white; }
        .label-kuliner { background-color: #dc3545; color: white; }

        .kelompok-aksi {
            display: flex;
            gap: 5px;
        }

        .pesan-sukses {
            padding: 15px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="menu-samping">
        <h2>JOGJAVA ADMIN</h2>
        <a href="dashboard.php"><i class="fa fa-home"></i> Dashboard</a>
        <a href="kelola_wisata.php" class="aktif"><i class="fa fa-map-marked-alt"></i> Kelola Wisata</a>
        <a href="pesan_kontak.php"><i class="fa fa-envelope"></i> Pesan Kontak</a>
        <a href="../logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="isi-konten">
        <div class="kepala-halaman">
            <div>
                <h1>Kelola Wisata</h1>
                <p>Manajemen data tempat wisata</p>
            </div>
            <a href="tambah_wisata.php" class="tombol tombol-utama">
                <i class="fa fa-plus"></i> Tambah Wisata Baru
            </a>
        </div>

        <?php if(isset($_GET['success'])): ?>
            <div class="pesan-sukses">
                <?php echo $_GET['success']; ?>
            </div>
        <?php endif; ?>

        <div class="wadah-tabel">
            <h2 style="margin-bottom: 20px;">Daftar Wisata</h2>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Wisata</th>
                        <th>Lokasi</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $nomor = 1;
                    while($data = mysqli_fetch_assoc($ambil_wisata)): 
                    ?>
                        <tr>
                            <td><?php echo $nomor++; ?></td>
                            <td>
                                <img src="../<?php echo $data['url_gambar']; ?>" alt="<?php echo $data['nama_wisata']; ?>" class="gambar-wisata">
                            </td>
                            <td><?php echo $data['nama_wisata']; ?></td>
                            <td><?php echo $data['lokasi']; ?></td>
                            <td>
                                <span class="label label-<?php echo $data['kategori']; ?>">
                                    <?php echo ucfirst($data['kategori']); ?>
                                </span>
                            </td>
                            <td>
                                <div class="kelompok-aksi">
                                    <a href="../detail.php?id=<?php echo $data['id_wisata']; ?>" class="tombol tombol-kecil tombol-utama" title="Detail" target="_blank">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <a href="edit_wisata.php?id=<?php echo $data['id_wisata']; ?>" class="tombol tombol-kecil tombol-kuning" title="Edit">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <a href="hapus_wisata.php?id=<?php echo $data['id_wisata']; ?>" class="tombol tombol-kecil tombol-merah" title="Hapus" onclick="return confirm('Yakin ingin menghapus wisata ini?')">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>