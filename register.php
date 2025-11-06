<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Akun</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    height: 100vh;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #000000, #434343);
    color: #fff;
}

/* ==== CONTAINER ==== */
.container {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(12px);
    padding: 45px 40px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(255, 255, 255, 0.1);
    width: 360px;
    text-align: center;
    color: #f5f5f5;
    border: 1px solid rgba(255, 255, 255, 0.15);
    animation: fadeIn 0.8s ease;
}

/* ==== JUDUL ==== */
h2 {
    margin-bottom: 20px;
    font-size: 24px;
    font-weight: 600;
    letter-spacing: 1px;
    color: #ffffff;
}

/* ==== INPUT ==== */
input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: none;
    border-radius: 8px;
    outline: none;
    background: rgba(255, 255, 255, 0.15);
    color: #ffffff;
    font-size: 14px;
    transition: 0.3s;
}

input::placeholder {
    color: #cccccc;
}

input:focus {
    background: rgba(255, 255, 255, 0.25);
}

/* ==== RECAPTCHA ==== */
.g-recaptcha {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    margin: 15px 0;
    transform: scale(0.98); /* opsional, biar pas proporsinya */
    transform-origin: center;
}

/* ==== BUTTON ==== */
button {
    width: 100%;
    padding: 10px;
    background: #ffffff;
    color: #000000;
    font-size: 16px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
    font-weight: 600;
}
button:hover {
    background: #e0e0e0;
}

/* ==== LINK ==== */
a {
    text-decoration: none;
    color: #f0f0f0;
    font-size: 14px;
    display: inline-block;
    margin-top: 15px;
    opacity: 0.8;
    transition: 0.3s;
}
a:hover {
    text-decoration: underline;
    opacity: 1;
}

/* ==== ANIMASI ==== */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
<div class="container">
    <h2>Daftar Akun</h2>
    <form action="" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm" placeholder="Konfirmasi Password" required>
        <div class="g-recaptcha" data-sitekey="sitekey"></div>

        <button type="submit" name="register">Daftar</button>
    </form>
    <a href="login.php">Sudah punya akun? Login</a>
</div>
</body>
</html>

<?php
include "connect.php";

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];
    $captcha  = $_POST['g-recaptcha-response'];

    if (!$captcha) {
        echo "<script>alert('Silakan centang reCAPTCHA terlebih dahulu!');</script>";
        exit();
    }

    $secretKey = "secretKey";
    $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$captcha}");
    $response = json_decode($verify);

    if (!$response->success) {
        echo "<script>alert('Verifikasi reCAPTCHA gagal!');</script>";
        exit();
    }

    if ($password !== $confirm) {
        echo "<script>alert('Konfirmasi password tidak cocok!');</script>";
        exit();
    }

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Username sudah terdaftar!');</script>";
        exit();
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hashed);

    if ($stmt->execute()) {
        echo "<script>alert('Pendaftaran berhasil! Silakan login.'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan!');</script>";
    }
}
?>
