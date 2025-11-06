<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #000000, #434343);
    margin: 0;
    padding: 0;
    height: 100vh;
    display: flex;
    flex-direction: column;
    color: #fff;
}

/* ==== NAVBAR ==== */
.navbar {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 40px;
    color: #f5f5f5;
    box-shadow: 0 4px 12px rgba(255, 255, 255, 0.08);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}
.navbar h2 {
    margin: 0;
    font-size: 20px;
    font-weight: 600;
    letter-spacing: 1px;
}
.navbar a {
    color: #000;
    background: #ffffff;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s;
}
.navbar a:hover {
    background: #e0e0e0;
}

/* ==== CARD CONTAINER ==== */
.container {
    display: flex;
    justify-content: center;
    align-items: center;
    flex: 1;
}

/* ==== CARD ==== */
.card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(12px);
    border-radius: 15px;
    padding: 40px 35px;
    width: 380px;
    text-align: center;
    color: #f5f5f5;
    border: 1px solid rgba(255, 255, 255, 0.15);
    box-shadow: 0 8px 25px rgba(255, 255, 255, 0.08);
    animation: fadeIn 0.8s ease;
}

.card h1 {
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 10px;
    color: #ffffff;
}
.card p {
    font-size: 15px;
    line-height: 1.6;
    opacity: 0.9;
}

/* ==== BUTTON ==== */
button {
    margin-top: 25px;
    background: #ffffff;
    color: #000000;
    border: none;
    padding: 10px 24px;
    border-radius: 8px;
    font-size: 15px;
    cursor: pointer;
    transition: 0.3s;
    font-weight: 600;
}
button:hover {
    background: #e0e0e0;
}

/* ==== ANIMASI ==== */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>

<div class="navbar">
    <h2>⚙️ Dashboard</h2>
    <a href="logout.php">Keluar</a>
</div>

<div class="container">
    <div class="card">
        <h1>Selamat Datang, <?php echo htmlspecialchars($username); ?> 👋</h1>
        <p>Anda berhasil login ke sistem.  
        Ini adalah halaman dashboard dengan tampilan monokrom modern dan efek kaca.</p>
        <button onclick="location.href='logout.php'">Logout</button>
    </div>
</div>
</body>
</html>