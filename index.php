<?php
session_start();
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>JOGJAVA</title>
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
    
    <div class="gambar-latar">
        <img src="foto/9a7a430c2e353c7402bf8b2fb0610467.jpg" alt="Background">
        <div class="teks-judul">
            <h1>SELAMAT DATANG DI JOGJAVA</h1><br>
        </div>
    </div>

    <div class="menu-kategori">
        <a href="kategori.php?kategori=kuliner" class="item-kategori">
            <div class="bulat-kategori">
                <i class="fa-solid fa-utensils"></i>
            </div>
            <span>KULINER</span>
        </a>
        
        <a href="kategori.php?kategori=pantai" class="item-kategori">
            <div class="bulat-kategori">
                <i class="fa-solid fa-water"></i>
            </div>
            <span>PANTAI</span>
        </a>
        
        <a href="kategori.php?kategori=sejarah" class="item-kategori">
            <div class="bulat-kategori">
                <i class="fa-solid fa-monument"></i>
            </div>
            <span>SEJARAH</span>
        </a>
        
        <a href="kategori.php?kategori=gunung" class="item-kategori">
            <div class="bulat-kategori">
                <i class="fa-solid fa-mountain"></i>
            </div>
            <span>GUNUNG</span>
        </a>
        
        <a href="kategori.php?kategori=budaya" class="item-kategori">
            <div class="bulat-kategori">
                <i class="fa-solid fa-landmark"></i>
            </div>
            <span>BUDAYA</span>
        </a>
    </div>

    <div class="konten-1">
        <div class="keterangan-1">
            <p><b>GUNUNG MERAPI</b> itu salah satu tempat yang wajib banget kamu datengin kalau main ke Jogja.</p>
            <p>Dari kejauhan aja udah keliatan gagah, apalagi pas kamu mulai naik ke kawasan lerengnya udah beda banget vibes nya. </p>
            <p>Di sini kamu bisa seru-seruan naik jeep buat lava tour, lihat sisa erupsi yang sekarang jadi spot wisata keren, dan nikmatin udara seger khas pegunungan.</p>
            <p>Banyak cerita dan pemandangan yang bikin kamu bakal bilang, "wah… ternyata Merapi sekeren ini, ya."</p>
        </div>
        <img src="foto/mrp.png" alt="gunung merapi">
    </div>

    <div class="konten-2">
        <img src="foto/gudeg bakpia 1.png" alt="gudeg dan bakpia">
        <div class="keterangan-2">
            <p><b>GUDEG</b> & <b>BAKPIA</b> Jogja itu dua kuliner yang selalu sukses bikin orang jatuh cinta sama Jogja.</p>
            <p>Gudeg dengan rasa manis-gurihnya dimasak pelan sampai teksturnya lembut dan aromanya bikin laper bahkan sebelum nyuap.</p>
            <p>Bakpia jadi temen ngemil yang pas banget kulit tipis lembut, isiannya manis, dan sekali coba biasanya langsung ngambil lagi.</p>
            <p>Perpaduan dua makanan ini bikin pengalaman jalan-jalan di Jogja makin lengkap, dengan sensasi hangat dan santai yang cuma bisa kamu temuin di kota ini.</p>
        </div>
    </div>

    <div class="batik">
        <img src="foto/batik.png" alt="">
    </div>

    <div class="galeri">
        <h1>GALLERY</h1>
        <p>disini tempatnya foto-foto cantik yang pasti kamu suka. sekali lihat pasti</p>
        <p>langsung jatuh cinta sama tempatnya :D</p>
        <p>yuk kepoin !!</p>
    </div>

    <div class="baris-1">
        <img src="foto/tuja.png" alt="tugu jogja">
        <img src="foto/pantaiii.png" alt="pantai">
        <img src="foto/bch.png" alt="heha pantai">
        <img src="foto/sisa hartaku.png" alt="sisa hartaku">
    </div>

    <div class="baris-2">
        <img src="foto/bakpia.png" alt="bakpia">
        <img src="foto/Benteng Vredeburg.png" alt="benteng">
        <img src="foto/gudg.png" alt="gudeg">
    </div>

    <footer>
        <div class="grup-footer">
            <div class="keterangan-footer">
                <p>Wisata Jogja hadir untuk menemani perjalananmu</p>
                <p>menjelajahi pantai, alam, budaya, kuliner,</p>
                <p>dan hiburan terbaik di Yogyakarta</p>
            </div>

            <div class="logo-bulat">
                <img src="foto/Rectangle.png" alt="logo">
            </div>

            <div class="menu-footer">
                <a href="index.php">BERANDA</a><br>
                <a href="favorit.php">FAVORIT</a><br>
                <a href="kontak.php">KONTAK</a>
            </div>
        </div>
    </footer>

    <script>
        function bukaMenu() {
            var menu = document.getElementById('menuUser');
            if(menu.style.display === 'block') {
                menu.style.display = 'none';
            } else {
                menu.style.display = 'block';
            }
        }

        // Tutup menu kalau klik di luar
        window.onclick = function(e) {
            if (!e.target.matches('.tombol-user')) {
                var menu = document.getElementById('menuUser');
                if (menu && menu.style.display === 'block') {
                    menu.style.display = 'none';
                }
            }
        }
    </script>
</body>
</html>