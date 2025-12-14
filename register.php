<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="register.css">
    <title>register</title>
</head>
<body>
    <div class="halaman-register">
        <div class="kotak-utama">
            <div class="bagian-gambar">
                <img src="foto/reg.png" alt="">
            </div>
        
            <div class="bagian-form">
                <div class="kotak-form">
                    <form action="P_reg.php" method="post">
                        <h1>REGISTER</h1>

                        <?php if(isset($_GET['error'])): ?>
                            <div class="pesan-error">
                                <?php echo $_GET['error']; ?>
                            </div>
                        <?php endif; ?>

                        <?php if(isset($_GET['success'])): ?>
                            <div class="pesan-sukses">
                                <?php echo $_GET['success']; ?>
                            </div>
                        <?php endif; ?>

                        <input type="text" name="username" placeholder="buatlah username kamu" required><br>
                        <input type="email" name="email" placeholder="masukkan email kamu" required><br>
                        <input type="password" name="password" placeholder="bikin password dulu" required><br>
                        <button type="submit">Register</button><br>
                        <p>udah punya akun? <a href="login.php">login yuk</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>