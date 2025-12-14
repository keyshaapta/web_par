<?php
session_start();
include "koneksi.php";

$id_wisata = isset($_GET['id']) ? $_GET['id'] : '';

if(empty($id_wisata)) {
    header("location:kategori.php");
    exit;
}

$sql = "SELECT * FROM wisata WHERE id_wisata = '$id_wisata'";
$query = mysqli_query($koneksi, $sql);

if(mysqli_num_rows($query) == 0) {
    header("location:kategori.php");
    exit;
}

$wisata = mysqli_fetch_assoc($query);

$udah_favorit = false;
if(isset($_SESSION['id_user'])) {
    $id_user = $_SESSION['id_user'];
    $cek_fav = mysqli_query($koneksi, "SELECT * FROM favorit WHERE id_user = '$id_user' AND id_wisata = '$id_wisata'");
    $udah_favorit = mysqli_num_rows($cek_fav) > 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="detail.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title><?php echo $wisata['nama_wisata']; ?> - JOGJAVA</title>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="logo">
                <img src="foto/Rectangle.png" alt="Logo">
                <h1>JOGJAVA</h1>
            </div>

            <div class="menu-navigasi">
                <a href="index.php">Beranda</a>
                <a href="favorit.php">Favorit</a>
                <a href="kontak.php">Kontak</a>
            </div>

            <?php if(isset($_SESSION['username'])): ?>
                <div class="info-user" onclick="bukaMenu()">
                    <div class="tombol-user">
                        Halo, <?php echo $_SESSION['username']; ?>
                    </div>
                    <div class="menu-dropdown" id="menuUser">
                        <a href="logout.php">Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <button><a href="login.php">Login</a></button>
            <?php endif; ?>
        </nav>
    </header>

    <div class="wadah-konten">
        <a href="kategori.php?kategori=<?php echo $wisata['kategori']; ?>" class="tombol-kembali">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>

        <div class="kartu-detail">
            <img src="<?php echo $wisata['url_gambar']; ?>" alt="<?php echo $wisata['nama_wisata']; ?>" class="gambar-detail">
            
            <div class="isi-detail">
                <span class="badge-kategori">
                    <i class="fa fa-tag"></i> <?php echo ucfirst($wisata['kategori']); ?>
                </span>
                
                <h1><?php echo $wisata['nama_wisata']; ?></h1>
                
                <div class="lokasi">
                    <i class="fa fa-map-marker-alt"></i>
                    <?php echo $wisata['lokasi']; ?>
                </div>
                
                <p class="deskripsi"><?php echo $wisata['deskripsi']; ?></p>
                
                <div class="grup-tombol">
                    <button class="tombol tombol-favorit <?php echo $udah_favorit ? 'aktif' : ''; ?>" onclick="ubahFavorit()">
                        <i class="fa fa-heart"></i>
                        <?php echo $udah_favorit ? 'Hapus dari Favorit' : 'Tambah ke Favorit'; ?>
                    </button>
                    <button class="tombol tombol-balik" onclick="history.back()">
                        <i class="fa fa-arrow-left"></i>
                        Kembali
                    </button>
                </div>
            </div>
        </div>
    </div>


    <script>
        function bukaMenu() {
            var menu = document.getElementById('menuUser');
            if(menu.style.display === 'block') {
                menu.style.display = 'none';
            } else {
                menu.style.display = 'block';
            }
        }

        window.onclick = function(e) {
            if (!e.target.matches('.tombol-user')) {
                var menu = document.getElementById('menuUser');
                if(menu && menu.style.display === 'block') {
                    menu.style.display = 'none';
                }
            }
        }

        function ubahFavorit() {
            <?php if(isset($_SESSION['id_user'])): ?>
                fetch('proses_favorit.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'id_wisata=<?php echo $id_wisata; ?>'
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        alert(data.message);
                        location.reload();
                    } else {
                        alert(data.message);
                    }
                });
            <?php else: ?>
                alert('Anda harus login terlebih dahulu untuk menambahkan favorit!');
                window.location.href = 'login.php';
            <?php endif; ?>
        }
    </script>
</body>
</html>