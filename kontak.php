<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="kontak.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>kontak</title>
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

    <?php if(isset($_GET['success'])): ?>
        <div class="pesan pesan-sukses" id="kotak-pesan">
            <i class="fa fa-check-circle"></i>
            <?php echo $_GET['success']; ?>
        </div>
    <?php endif; ?>

    <?php if(isset($_GET['error'])): ?>
        <div class="pesan pesan-error" id="kotak-pesan">
            <i class="fa fa-exclamation-circle"></i>
            <?php echo $_GET['error']; ?>
        </div>
    <?php endif; ?>

    <div class="wadah-slider">
        <div class="slider">
            <div class="slide aktif">
                <img src="foto/mangunan.jpg" alt="Slide 1">
            </div>
            <div class="slide">
                <img src="foto/kukup.jpg" alt="Slide 2">
            </div>
            <div class="slide">
                <img src="foto/hand place.jpg" alt="Slide 3">
            </div>
            <div class="slide">
                <img src="foto/world trav.jpg" alt="Slide 4">
            </div>

            <div class="teks-judul">
                <h1>AYO ISI SARANMU DISINI</h1>
            </div>
        </div>
    </div>

    <div class="gabungan">
        <div class="kotak-form">
            <form action="P_kontak.php" method="GET">
                <label for="">Nama</label><br>
                <input type="text" name="nama" required><br><br><br>

                <label for="">Email</label><br>
                <input type="email" name="email" required><br><br><br>

                <label for="">Pesan</label><br>
                <textarea name="pesan" required></textarea><br><br>

                <button type="submit">Kirim</button>
            </form>
        </div>

        <div class="kotak-jogja">
            <h1>J</h1>
            <h1>O</h1>
            <h1>G</h1>
            <h1>J</h1>
            <h1>A</h1>
            <h1>V</h1>
            <h1>A</h1>
        </div>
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
        // Slider otomatis
        let i = 0;
        const slides = document.querySelectorAll('.slide');

        setInterval(() => {
            slides[i].classList.remove('aktif');
            i = (i + 1) % slides.length;
            slides[i].classList.add('aktif');
        }, 3000);

        // Menu dropdown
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

        // Hilangkan pesan otomatis setelah 5 detik
        const pesan = document.getElementById('kotak-pesan');
        if(pesan) {
            setTimeout(() => {
                pesan.remove();
            }, 5000);
        }
    </script>
</body>
</html>