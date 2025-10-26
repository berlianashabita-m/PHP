<?php
// === Kredensial Valid yang Ditentukan (Hardcoded String) ===
define('VALID_USERNAME', 'admin');
define('VALID_PASSWORD', '123456');

$message = "Akses ditolak.";
$success = false;

// 1. Cek apakah form disubmit dari login.html
if (isset($_POST['submit'])) {
    
    // Ambil input dan bersihkan (walaupun string sederhana, kebiasaan sanitasi itu baik)
    $input_username = trim($_POST['username']);
    $input_password = $_POST['password']; // Password tidak di-trim untuk akurasi

    // 2. Validasi input: bandingkan dengan string yang ditentukan
    if ($input_username === VALID_USERNAME && $input_password === VALID_PASSWORD) {
        
        // --- Berhasil Login ---
        $message = "Login Berhasil! Selamat datang, " . htmlspecialchars($input_username) . ".";
        $success = true;

        // Praktik terbaik: Lakukan pengalihan (redirect) ke halaman tujuan (misal: dashboard.php)
        // header("Location: dashboard.php");
        // exit();
        
    } else {
        
        // --- Gagal Login ---
        $message = "Login Gagal. Username atau Password salah.";
        $success = false;
        
    }
} else {
    // Jika diakses tanpa submit form
    $message = "Akses dilarang. Silakan gunakan formulir login.";
    $success = null;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Validasi Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .result-container {
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 350px;
            text-align: center;
        }
        h2 {
            color: #333;
            margin-bottom: 1.5rem;
        }
        .message-box {
            padding: 15px;
            border-radius: 5px;
            font-weight: bold;
            margin-bottom: 1rem;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .info {
            background-color: #e2e3e5;
            color: #383d41;
            border: 1px solid #d6d8db;
        }
        a {
            display: inline-block;
            margin-top: 1.5rem;
            text-decoration: none;
            color: #007bff;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="result-container">
        <h2>Hasil Validasi</h2>
        <div class="message-box <?php 
            if ($success === true) echo 'success';
            elseif ($success === false) echo 'error';
            else echo 'info';
        ?>">
            <?php echo $message; ?>
        </div>
        
        <a href="login.html">Kembali ke Formulir</a>
    </div>
</body>
</html>