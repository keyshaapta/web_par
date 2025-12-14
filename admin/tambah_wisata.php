<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:../login.php?error=Akses ditolak!");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_wisata'];
    $tempat = $_POST['lokasi'];
    $jenis = $_POST['kategori'];
    $cerita = $_POST['deskripsi'];
    
    // Proses upload gambar
    $nama_file = $_FILES['gambar']['name'];
    $ukuran_file = $_FILES['gambar']['size'];
    $tmp_file = $_FILES['gambar']['tmp_name'];
    $error_file = $_FILES['gambar']['error'];
    
    // Cek apakah ada error saat upload
    if($error_file === 0) {
        // Ambil ekstensi file
        $ekstensi_file = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
        
        // Cek apakah file adalah gambar
        $ekstensi_ok = array('jpg', 'jpeg', 'png', 'gif');
        
        if(in_array($ekstensi_file, $ekstensi_ok)) {
            // Buat nama file baru yang unik (hilangkan spasi)
            $nama_baru = time() . '_' . str_replace(' ', '_', $nama_file);
            
            // Folder tempat simpan gambar
            $folder_upload = '../uploads/';
            
            // Buat folder uploads kalau belum ada
            if(!file_exists($folder_upload)) {
                mkdir($folder_upload, 0777, true);
            }
            
            // Pindahkan file ke folder uploads
            if(move_uploaded_file($tmp_file, $folder_upload . $nama_baru)) {
                // Path gambar yang disimpan di database
                $path_gambar = 'uploads/' . $nama_baru;
                
                $query_simpan = "INSERT INTO wisata (nama_wisata, lokasi, kategori, deskripsi, url_gambar) 
                        VALUES ('$nama', '$tempat', '$jenis', '$cerita', '$path_gambar')";
                
                $hasil = mysqli_query($koneksi, $query_simpan);
                
                if($hasil) {
                    header("location:kelola_wisata.php?success=Wisata berhasil ditambahkan!");
                    exit;
                } else {
                    $pesan_error = "Gagal menyimpan data ke database!";
                }
            } else {
                $pesan_error = "Gagal upload gambar! Pastikan folder uploads ada dan bisa di-write.";
            }
        } else {
            $pesan_error = "File harus berupa gambar (jpg, jpeg, png, gif)!";
        }
    } else {
        $pesan_error = "Terjadi error saat upload file!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Tambah Wisata - JOGJAVA Admin</title>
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

        .kotak-upload {
            border: 2px dashed #ddd;
            padding: 30px;
            text-align: center;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .kotak-upload:hover {
            border-color: #a47912;
            background-color: #f9f9f9;
        }

        .kotak-upload i {
            font-size: 50px;
            color: #a47912;
            margin-bottom: 15px;
        }

        .kotak-upload p {
            color: #666;
            margin-top: 10px;
        }

        #preview-gambar {
            max-width: 300px;
            margin-top: 15px;
            display: none;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
            <h1>Tambah Tempat Wisata Baru</h1>

            <?php if(isset($pesan_error)): ?>
                <div class="pesan-error"><?php echo $pesan_error; ?></div>
            <?php endif; ?>

            <form method="POST" action="" enctype="multipart/form-data">
                <div class="kelompok-input">
                    <label for="nama_wisata">Nama Wisata *</label>
                    <input type="text" id="nama_wisata" name="nama_wisata" required>
                </div>

                <div class="kelompok-input">
                    <label for="lokasi">Lokasi *</label>
                    <input type="text" id="lokasi" name="lokasi" required placeholder="Contoh: Bantul, Yogyakarta">
                </div>

                <div class="kelompok-input">
                    <label for="kategori">Kategori *</label>
                    <select id="kategori" name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="pantai">Pantai</option>
                        <option value="gunung">Gunung</option>
                        <option value="budaya">Budaya</option>
                        <option value="sejarah">Sejarah</option>
                        <option value="kuliner">Kuliner</option>
                    </select>
                </div>

                <div class="kelompok-input">
                    <label for="deskripsi">Deskripsi Singkat *</label>
                    <textarea id="deskripsi" name="deskripsi" required placeholder="Tuliskan deskripsi menarik tentang tempat wisata ini..."></textarea>
                </div>

                <div class="kelompok-input">
                    <label>Upload Gambar *</label>
                    <div class="kotak-upload" onclick="document.getElementById('file-gambar').click()">
                        <i class="fa fa-cloud-upload-alt"></i>
                        <h3>Klik untuk upload gambar</h3>
                        <p>Format: JPG, JPEG, PNG, GIF</p>
                    </div>
                    <input type="file" id="file-gambar" name="gambar" accept="image/*" required style="display: none;" onchange="tampilPreview(this)">
                    <img id="preview-gambar" alt="Preview">
                </div>

                <div class="kelompok-tombol">
                    <button type="submit" class="tombol tombol-utama">
                        <i class="fa fa-save"></i> Simpan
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
                    var preview = document.getElementById('preview-gambar');
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>