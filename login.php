<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css">
    <title>login</title>
</head>
<body>
    <div class="halaman-login">
        <div class="kotak-utama">
            <div class="bagian-gambar">
                <img src="foto/lgn.png" alt="">
            </div>
        
            <div class="bagian-form">
                <div class="kotak-form">
                    <form action="P_lgn.php" method="post">
                        <h1>LOGIN</h1>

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

                        <input type="text" name="email" placeholder="masukkan email kamu" required><br>
                        <input type="password" name="password" placeholder="masukkan password kamu" required><br>
                        <button type="submit">Login</button>
                        <p>belum punya akun? <a href="register.php">register yuk</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>