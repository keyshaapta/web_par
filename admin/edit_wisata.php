<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:../login.php?error=Akses ditolak!");
    exit;
}

$id = $_GET['id'];

if(empty($id)) {
    header("location:kelola_wisata.php");
    exit;
}

$ambil_data = mysqli_query($koneksi, "SELECT * FROM wisata WHERE id_wisata = '$id'");

if(mysqli_num_rows($ambil_data) == 0) {
    header("location:kelola_wisata.php?error=Data tidak ditemukan!");
    exit;
}

$data_wisata = mysqli_fetch_assoc($ambil_data);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_wisata'];
    $tempat = $_POST['lokasi'];
    $jenis = $_POST['kategori'];
    $cerita = $_POST['deskripsi'];
    
    // Cek apakah user upload gambar baru
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $nama_file = $_FILES['gambar']['name'];
        $tmp_file = $_FILES['gambar']['tmp_name'];
        $ekstensi_file = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
        $ekstensi_ok = array('jpg', 'jpeg', 'png', 'gif');
        
        if(in_array($ekstensi_file, $ekstensi_ok)) {
            // Upload gambar baru
            $nama_baru = time() . '_' . str_replace(' ', '_', $nama_file);
            $folder_upload = '../uploads/';
            
            // Buat folder uploads kalau belum ada
            if(!file_exists($folder_upload)) {
                mkdir($folder_upload, 0777, true);
            }
            
            if(move_uploaded_file($tmp_file, $folder_upload . $nama_baru)) {
                // Hapus gambar lama setelah upload berhasil
                if(file_exists('../' . $data_wisata['url_gambar'])) {
                    unlink('../' . $data_wisata['url_gambar']);
                }
                $path_gambar = 'uploads/' . $nama_baru;
            } else {
                $pesan_error = "Gagal upload gambar!";
                $path_gambar = $data_wisata['url_gambar'];
            }
        } else {
            $pesan_error = "File harus berupa gambar (jpg, jpeg, png, gif)!";
            $path_gambar = $data_wisata['url_gambar'];
        }
    } else {
        // Tetap pakai gambar lama
        $path_gambar = $data_wisata['url_gambar'];
    }
    
    if(!isset($pesan_error)) {
        $query_update = "UPDATE wisata SET 
                nama_wisata = '$nama',
                lokasi = '$tempat',
                kategori = '$jenis',
                deskripsi = '$cerita',
                url_gambar = '$path_gambar'
                WHERE id_wisata = '$id'";
        
        $hasil = mysqli_query($koneksi, $query_update);
        
        if($hasil) {
            header("location:kelola_wisata.php?success=Wisata berhasil diupdate!");
            exit;
        } else {
            $pesan_error = "Gagal mengupdate wisata!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Edit Wisata - JOGJAVA Admin</title>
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

        .wadah-form {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            max-width: 800px;
        }

        .wadah-form h1 {
            color: #333;
            margin-bottom: 30px;
        }

        .kelompok-input {
            margin-bottom: 25px;
        }

        .kelompok-input label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }

        .kelompok-input input,
        .kelompok-input select,
        .kelompok-input textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Poppins';
            font-size: 14px;
        }

        .kelompok-input textarea {
            min-height: 120px;
            resize: vertical;
        }

        .kelompok-input input:focus,
        .kelompok-input select:focus,
        .kelompok-input textarea:focus {
            outline: none;
            border-color: #a47912;
        }

        .kelompok-tombol {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .tombol {
            padding: 12px 30px;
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

        .tombol-abu {
            background-color: #6c757d;
            color: white;
        }

        .tombol-abu:hover {
            background-color: #5a6268;
        }

        .pesan-error {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .preview-gambar {
            margin-top: 10px;
            max-width: 300px;
        }

        .preview-gambar img {
            width: 100%;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .kotak-upload {
            border: 2px dashed #ddd;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .kotak-upload:hover {
            border-color: #a47912;
            background-color: #f9f9f9;
        }

        .kotak-upload i {
            font-size: 30px;
            color: #a47912;
            margin-bottom: 10px;
        }

        .kotak-upload p {
            color: #666;
            font-size: 13px;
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
        <div class="wadah-form">
            <h1>Edit Data Wisata</h1>

            <?php if(isset($pesan_error)): ?>
                <div class="pesan-error"><?php echo $pesan_error; ?></div>
            <?php endif; ?>

            <form method="POST" action="" enctype="multipart/form-data">
                <div class="kelompok-input">
                    <label for="nama_wisata">Nama Wisata *</label>
                    <input type="text" id="nama_wisata" name="nama_wisata" value="<?php echo $data_wisata['nama_wisata']; ?>" required>
                </div>

                <div class="kelompok-input">
                    <label for="lokasi">Lokasi *</label>
                    <input type="text" id="lokasi" name="lokasi" value="<?php echo $data_wisata['lokasi']; ?>" required>
                </div>

                <div class="kelompok-input">
                    <label for="kategori">Kategori *</label>
                    <select id="kategori" name="kategori" required>
                        <option value="pantai" <?php echo $data_wisata['kategori'] == 'pantai' ? 'selected' : ''; ?>>Pantai</option>
                        <option value="gunung" <?php echo $data_wisata['kategori'] == 'gunung' ? 'selected' : ''; ?>>Gunung</option>
                        <option value="budaya" <?php echo $data_wisata['kategori'] == 'budaya' ? 'selected' : ''; ?>>Budaya</option>
                        <option value="sejarah" <?php echo $data_wisata['kategori'] == 'sejarah' ? 'selected' : ''; ?>>Sejarah</option>
                        <option value="kuliner" <?php echo $data_wisata['kategori'] == 'kuliner' ? 'selected' : ''; ?>>Kuliner</option>
                    </select>
                </div>

                <div class="kelompok-input">
                    <label for="deskripsi">Deskripsi Singkat *</label>
                    <textarea id="deskripsi" name="deskripsi" required><?php echo $data_wisata['deskripsi']; ?></textarea>
                </div>

                <div class="kelompok-input">
                    <label>Gambar Saat Ini:</label>
                    <div class="preview-gambar">
                        <img src="../<?php echo $data_wisata['url_gambar']; ?>" alt="Gambar Lama" id="pratinjau">
                    </div>
                    
                    <div class="kotak-upload" onclick="document.getElementById('file-gambar').click()">
                        <i class="fa fa-upload"></i>
                        <p>Klik untuk ganti gambar (Opsional)</p>
                        <p style="font-size: 11px; margin-top: 5px;">Format: JPG, JPEG, PNG, GIF</p>
                    </div>
                    <input type="file" id="file-gambar" name="gambar" accept="image/*" style="display: none;" onchange="tampilPreview(this)">
                </div>

                <div class="kelompok-tombol">
                    <button type="submit" class="tombol tombol-utama">
                        <i class="fa fa-save"></i> Update
                    </button>
                    <a href="kelola_wisata.php" class="tombol tombol-abu">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function tampilPreview(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                
                reader.onload = function(e) {
                    document.getElementById('pratinjau').src = e.target.result;
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>