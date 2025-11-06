<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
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

.container {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(12px);
    padding: 40px 35px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(255, 255, 255, 0.1);
    width: 320px;
    text-align: center;
    color: #f5f5f5;
    border: 1px solid rgba(255, 255, 255, 0.15);
}

h2 {
    margin-bottom: 20px;
    font-size: 24px;
    font-weight: 600;
    color: #ffffff;
    letter-spacing: 1px;
}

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

.g-recaptcha {
    display: flex;
    justify-content: center;
    margin: 15px 0;
}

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
</style>
<!-- ✅ reCAPTCHA script -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
<div class="container">
    <h2>Login</h2>
    <form action="" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <div class="g-recaptcha" data-sitekey="sitekey"></div>

        <button type="submit" name="login">Masuk</button>
    </form>
    <a href="register.php">Belum punya akun? Daftar</a>
</div>
</body>
</html>

<?php
include "connect.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $captcha  = $_POST['g-recaptcha-response'];

    if (!$captcha) {
        echo "<script>alert('Silakan centang reCAPTCHA terlebih dahulu!');</script>";
        exit();
    }

    // ✅ Verifikasi ke server Google
    $secretKey = "secretKey";
    $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$captcha}");
    $response = json_decode($verify);

    if (!$response->success) {
        echo "<script>alert('Verifikasi reCAPTCHA gagal!');</script>";
        exit();
    }

    // ✅ Jika reCAPTCHA valid, lanjut login
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('Password salah!');</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan!');</script>";
    }
}
?>
