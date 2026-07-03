<?php
session_start();
require 'config.php';

$message = "";

// Proses Login
if (isset($_POST['login'])) {
    $username = $_POST['email']; 
    $password = $_POST['password'];
    
    // Ambil data user
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // 1. Simpan data ke session
        $_SESSION['login'] = true;
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role']; 
        
        // 2. PERBAIKAN: Update waktu login terakhir ke database
        // Pastikan kolom 'last_login' sudah ada di tabel users
        $stmt_update = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
        $stmt_update->execute([$user['id']]);
        
        header("Location: index.php");
        exit;
    } else {
        $message = "Username atau Password salah!";
    }
}

// Proses Signup
if (isset($_POST['signup'])) {
    $username = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->execute([$username, $password, 'anggota']);
        $message = "Akun berhasil dibuat! Silakan Login.";
    } catch (PDOException $e) {
        $message = "Gagal: Username sudah terpakai.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Signup</title>
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@200;400;600&display=swap");
        * { padding: 0; margin: 0; box-sizing: border-box; font-family: "Poppins", sans-serif; }
        body { background: #f6f5f7; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .container { background: #fff; border-radius: 10px; box-shadow: 0 14px 28px rgba(0,0,0,0.25); position: relative; overflow: hidden; width: 768px; max-width: 100%; min-height: 480px; }
        .form-container { position: absolute; top: 0; height: 100%; transition: all 0.6s ease-in-out; }
        .sign-in-container { left: 0; width: 50%; z-index: 2; }
        .sign-up-container { left: 0; width: 50%; opacity: 0; z-index: 1; }
        form { background: #fff; display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; padding: 0 50px; text-align: center; }
        input { background: #eee; border: none; padding: 12px 15px; margin: 8px 0; width: 100%; }
        
        button { border-radius: 20px; border: 1px solid #2f9cf4; background: #2f9cf4; color: #fff; font-size: 12px; font-weight: bold; padding: 12px 45px; cursor: pointer; text-transform: uppercase; transition: 0.3s; }
        button:hover { background: #1c85db; }
        
        .container.right-panel-active .sign-in-container { transform: translateX(100%); }
        .container.right-panel-active .sign-up-container { transform: translateX(100%); opacity: 1; z-index: 5; }
        .overlay-container { position: absolute; top: 0; left: 50%; width: 50%; height: 100%; overflow: hidden; transition: transform 0.6s ease-in-out; z-index: 100; }
        .container.right-panel-active .overlay-container { transform: translateX(-100%); }
        
        .overlay { background: #2f9cf4; background: linear-gradient(to right, #1c85db, #2f9cf4); color: #fff; position: relative; left: -100%; height: 100%; width: 200%; transition: transform 0.6s ease-in-out; }
        .container.right-panel-active .overlay { transform: translateX(50%); }
        .overlay-panel { position: absolute; display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; width: 50%; padding: 0 40px; }
        .overlay-right { right: 0; }
        .ghost { background: transparent; border-color: #fff; }
    </style>
</head>
<body>

<div class="container" id="container">
    <div class="form-container sign-up-container">
        <form method="POST">
            <h1>Buat Akun</h1>
            <input type="text" name="name" placeholder="Username" required />
            <input type="password" name="password" placeholder="Password" required />
            <button name="signup">Daftar</button>
        </form>
    </div>

    <div class="form-container sign-in-container">
        <form method="POST">
            <h1>Sign in</h1>
            <p style="color:red; font-size:12px; margin-bottom:10px;"><?php echo $message; ?></p>
            <input type="text" name="email" placeholder="Username" required />
            <input type="password" name="password" placeholder="Password" required />
            <button name="login">Sign In</button>
        </form>
    </div>

    <div class="overlay-container">
        <div class="overlay">
            <div class="overlay-panel overlay-left">
                <h1>Selamat Datang!</h1>
                <button class="ghost" id="signIn">Sign In</button>
            </div>
            <div class="overlay-panel overlay-right">
                <h1>Halo, Kawan!</h1>
                <p>Belum punya akun? Daftar sekarang.</p>
                <button class="ghost" id="signUp">Sign Up</button>
            </div>
        </div>
    </div>
</div>

<script>
    const signUpButton = document.getElementById('signUp');
    const signInButton = document.getElementById('signIn');
    const container = document.getElementById('container');
    signUpButton.addEventListener('click', () => container.classList.add("right-panel-active"));
    signInButton.addEventListener('click', () => container.classList.remove("right-panel-active"));
</script>

</body>
</html>