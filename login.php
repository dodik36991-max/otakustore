<?php
session_start();
include "koneksi.php";

$bg = file_exists("gambar/bg.jpg") ? "gambar/bg.jpg" : "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    // 🔥 ambil data user
    $query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' AND password='$password'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        $_SESSION['user'] = $data['username'];

        // 🔥 TAMBAHAN PENTING (GA NGUBAH TAMPILAN)
        $_SESSION['role'] = $data['role'];

        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login - Toko Komik</title>

<style>
body {
    font-family: Arial;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    position: relative;
}

/* 🔥 OVERLAY LEBIH TERANG */
body::before {
    content: "";
    position: absolute;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.25);
}

/* 🔥 LOGIN BOX */
.login-box {
    position: relative;
    z-index: 2;

    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(10px);
    padding: 35px;
    border-radius: 20px;
    width: 340px;

    text-align: center;
    color: white;

    opacity: 0.85;
    transform: scale(0.97);

    transition: 0.4s;
}

/* HOVER */
.login-box:hover {
    opacity: 1;
    transform: scale(1.03);
    box-shadow: 0 0 20px rgba(255,255,255,0.4);
}

/* ANIMASI */
.login-box {
    animation: muncul 0.7s ease;
}

@keyframes muncul {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 0.85;
        transform: translateY(0);
    }
}

.login-box h2 {
    margin-bottom: 20px;
}

/* INPUT */
.input-group {
    margin-bottom: 15px;
}

.input-group input {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: none;
    outline: none;
    box-sizing: border-box;
}

/* BUTTON */
.btn {
    width: 100%;
    padding: 12px;
    margin-top: 5px;
    background: rgba(255,255,255,0.35);
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
    box-sizing: border-box;
}

.btn:hover {
    background: rgba(255,255,255,0.6);
}

/* ERROR */
.error {
    color: #ffdddd;
    font-size: 13px;
    margin-bottom: 10px;
}
</style>

</head>

<body style="<?php echo $bg ? "background: url('gambar/bg.jpg') no-repeat center center/cover;" : "background: linear-gradient(90deg, #1e3c72, #2a5298);"; ?>">

<div class="login-box">
    <h2>Login</h2>

    <?php if (isset($error)) { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST">
        <div class="input-group">
            <input type="text" name="username" placeholder="Username" required>
        </div>

        <div class="input-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button class="btn" name="login">Login</button>
    </form>
</div>

</body>
</html>