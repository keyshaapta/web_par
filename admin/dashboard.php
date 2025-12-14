<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:../login.php?error=Akses ditolak!");
    exit;
}

// Ambil statistik per kategori
$hasil_stats = mysqli_query($koneksi, "SELECT kategori, COUNT(*) as jumlah FROM wisata GROUP BY kategori");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Dashboard Admin - JOGJAVA</title>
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
        }

        .kepala-halaman p {
            color: #666;
            margin-top: 5px;
        }

        .wadah-kotak-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .kotak-stat {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .kotak-stat i {
            font-size: 40px;
            color: #a47912;
            margin-bottom: 10px;
        }

        .kotak-stat h3 {
            font-size: 32px;
            color: #333;
            margin-bottom: 5px;
        }

        .kotak-stat p {
            color: #666;
            font-size: 14px;
        }

        .badge-pantai { background-color: #17a2b8; color: white; }
        .badge-gunung { background-color: #28a745; color: white; }
        .badge-budaya { background-color: #ffc107; color: #333; }
        .badge-sejarah { background-color: #6c757d; color: white; }
        .badge-kuliner { background-color: #dc3545; color: white; }
    </style>
</head>
<body>
    <div class="menu-samping">
        <h2>JOGJAVA ADMIN</h2>
        <a href="dashboard.php" class="aktif"><i class="fa fa-home"></i> Dashboard</a>
        <a href="kelola_wisata.php"><i class="fa fa-map-marked-alt"></i> Kelola Wisata</a>
        <a href="pesan_kontak.php"><i class="fa fa-envelope"></i> Pesan Kontak</a>
        <a href="../logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="isi-konten">
        <div class="kepala-halaman">
            <h1>Dashboard Admin</h1>
            <p>Selamat datang, <?php echo $_SESSION['username']; ?>!</p>
        </div>

        <div class="wadah-kotak-stats">
            <?php while($stat = mysqli_fetch_assoc($hasil_stats)): ?>
                <div class="kotak-stat">
                    <i class="fa fa-map-marker-alt"></i>
                    <h3><?php echo $stat['jumlah']; ?></h3>
                    <p>Wisata <?php echo ucfirst($stat['kategori']); ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>