<?php
session_start();
include "koneksi.php";

$kategori_filter = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$cari = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT * FROM wisata WHERE 1=1";

if(!empty($kategori_filter)) {
    $sql .= " AND kategori = '$kategori_filter'";
}

if(!empty($cari)) {
    $sql .= " AND nama_wisata LIKE '%$cari%'";
}

$sql .= " ORDER BY kategori, id_wisata ASC";
$query = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Kategori Wisata</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inknut+Antiqua:wght@300;400;500;600;700;800;900&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: white;
            font-family: 'Poppins', sans-serif;
        }

       header {
    position: fixed;
    width: 100%;
    z-index: 100;
}

.navbar {
    margin-top: -120px;
    background: rgba(255, 255, 255, 0.5);
    height: 100px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.logo {
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo img {
    width: 130px;
    height: 110px;
    padding: 10px;
}

.logo h1 {
    font-family: Inknut Antiqua;
    color: #a47912;
    text-shadow: 3px 3px 6px #ffffff;
}

.menu-navigasi {
    margin-right: 100px;
}

.menu-navigasi a {
   padding: 10px;
   text-decoration: none;
   font-family: Inknut Antiqua;
   font-size: 18px;
   color: #a47912;
   text-shadow: 3px 3px 6px grey;
}

.menu-navigasi a:hover {
    color: white;
    background-color: #a47912;
    padding: 5px;
    border-radius: 20px;
}

.navbar button{
    background-color: #a47912;
    width: 90px;
    padding: 5px;
    border: none;
    border-radius: 20px;
    cursor: pointer;
    margin-right: 10px;
}

.navbar button a {
    color: white;
    text-decoration: none;
    font-family: Inknut Antiqua;
    font-size: 20px;
}

.navbar button:hover {
    background-color: grey;
}

.info-user {
    position: relative;
    cursor: pointer;
}

.tombol-user {
    background-color: #a47912;
    padding: 5px 15px;
    border-radius: 20px;
    color: white;
    font-family: Inknut Antiqua;
    font-size: 15px;
    margin-right: 10px;
}

.menu-dropdown {
    display: none;
    position: absolute;
    top: 45px;
    right: 0;
    background: white;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    border-radius: 10px;
    min-width: 150px;
    z-index: 1000;
}

.menu-dropdown a {
    display: block;
    padding: 10px 20px;
    color: #a47912;
    text-decoration: none;
    font-size: 16px;
    font-family: Poppins;
}

.menu-dropdown a:hover {
    background-color: #f0f0f0;
}

        .wadah-konten {
            margin-top: 120px;
            padding: 40px;
            max-width: 1400px;
            margin-left: auto;
            margin-right: auto;
        }

        .bagian-judul {
            text-align: center;
            margin-bottom: 40px;
        }

        .bagian-judul h1 {
            font-family: 'Inknut Antiqua';
            color: #a47912;
            font-size: 42px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .kotak-cari {
            max-width: 600px;
            margin: 30px auto;
            position: relative;
        }

        .kotak-cari input {
            width: 100%;
            padding: 15px 50px 15px 20px;
            border: 2px solid #a47912;
            border-radius: 30px;
            font-size: 16px;
            font-family: 'Poppins';
        }

        .kotak-cari button {
            position: absolute;
            right: 5px;
            top: 5px;
            background-color: #a47912;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
        }

        .filter-kategori {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .filter-kategori a {
            padding: 10px 25px;
            background-color: #f0f0f0;
            color: #a47912;
            text-decoration: none;
            border-radius: 20px;
            font-family: 'Poppins';
            font-weight: 500;
        }

        .filter-kategori a:hover,
        .filter-kategori a.aktif {
            background-color: #a47912;
            color: white;
        }

        .grid-wisata {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-bottom: 50px;
        }

        .kartu-wisata {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .kartu-wisata:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .kartu-wisata img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .isi-kartu {
            padding: 20px;
        }

        .isi-kartu h3 {
            font-family: 'Poppins';
            color: #333;
            font-size: 20px;
            margin-bottom: 10px;
        }

        .isi-kartu .lokasi {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .isi-kartu .badge-kategori {
            display: inline-block;
            padding: 5px 15px;
            background-color: #a47912;
            color: white;
            border-radius: 15px;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .isi-kartu .deskripsi {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .tombol-kartu {
            display: flex;
            gap: 10px;
        }

        .tombol {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-family: 'Poppins';
            font-size: 14px;
        }

        .tombol-detail {
            background-color: #a47912;
            color: white;
        }

        .tombol-detail:hover {
            background-color: #8a6510;
        }

        .tombol-favorit {
            background-color: #f0f0f0;
            color: #a47912;
        }

        .tombol-favorit:hover {
            background-color: #a47912;
            color: white;
        }

        .tombol-favorit.aktif {
            background-color: #ff6b6b;
            color: white;
        }

        .tidak-ada-data {
            text-align: center;
            padding: 50px;
            color: #999;
            font-size: 18px;
        }

        @media (max-width: 1024px) {
            .grid-wisata {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .grid-wisata {
                grid-template-columns: 1fr;
            }
        }
    </style>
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
        <div class="bagian-judul">
            <h1>
                <?php 
                if($kategori_filter) {
                    echo "WISATA " . strtoupper($kategori_filter);
                } else {
                    echo "SEMUA WISATA";
                }
                ?>
            </h1>
            
            <div class="kotak-cari">
                <form action="" method="GET">
                    <?php if($kategori_filter): ?>
                        <input type="hidden" name="kategori" value="<?php echo $kategori_filter; ?>">
                    <?php endif; ?>
                    <input type="text" name="search" placeholder="Cari wisata..." value="<?php echo $cari; ?>">
                    <button type="submit"><i class="fa fa-search"></i></button>
                </form>
            </div>
        </div>

        <div class="filter-kategori">
            <a href="kategori.php" class="<?php echo empty($kategori_filter) ? 'aktif' : ''; ?>">Semua</a>
            <a href="kategori.php?kategori=pantai" class="<?php echo $kategori_filter == 'pantai' ? 'aktif' : ''; ?>">Pantai</a>
            <a href="kategori.php?kategori=gunung" class="<?php echo $kategori_filter == 'gunung' ? 'aktif' : ''; ?>">Gunung</a>
            <a href="kategori.php?kategori=budaya" class="<?php echo $kategori_filter == 'budaya' ? 'aktif' : ''; ?>">Budaya</a>
            <a href="kategori.php?kategori=sejarah" class="<?php echo $kategori_filter == 'sejarah' ? 'aktif' : ''; ?>">Sejarah</a>
            <a href="kategori.php?kategori=kuliner" class="<?php echo $kategori_filter == 'kuliner' ? 'aktif' : ''; ?>">Kuliner</a>
        </div>

        <div class="grid-wisata">
            <?php if(mysqli_num_rows($query) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($query)): ?>
                    <div class="kartu-wisata">
                        <img src="<?php echo $row['url_gambar']; ?>" alt="<?php echo $row['nama_wisata']; ?>">
                        <div class="isi-kartu">
                            <span class="badge-kategori"><?php echo ucfirst($row['kategori']); ?></span>
                            <h3><?php echo $row['nama_wisata']; ?></h3>
                            <div class="lokasi">
                                <i class="fa fa-map-marker-alt"></i>
                                <?php echo $row['lokasi']; ?>
                            </div>
                            <p class="deskripsi"><?php echo $row['deskripsi']; ?></p>
                            <div class="tombol-kartu">
                                <button class="tombol tombol-detail" onclick="lihatDetail(<?php echo $row['id_wisata']; ?>)">
                                    <i class="fa fa-info-circle"></i> Detail
                                </button>
                                <button class="tombol tombol-favorit" onclick="ubahFavorit(<?php echo $row['id_wisata']; ?>)">
                                    <i class="fa fa-heart"></i> Favorit
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="tidak-ada-data" style="grid-column: 1/-1;">
                    <i class="fa fa-search" style="font-size: 48px; color: #ddd; margin-bottom: 20px;"></i>
                    <p>Tidak ada wisata yang ditemukan</p>
                </div>
            <?php endif; ?>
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

        function lihatDetail(id) {
            window.location.href = 'detail.php?id=' + id;
        }

        function ubahFavorit(id) {
            <?php if(isset($_SESSION['id_user'])): ?>
                fetch('proses_favorit.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'id_wisata=' + id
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