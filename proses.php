<?php
    $nama = htmlspecialchars($_POST['nama'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $pesan = htmlspecialchars($_POST['pesan'] ?? '');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Penerima</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>
<main>    
    <h1>Data Buku Tamu</h1>

    Nama: <?php echo $nama; ?><br>
    Email: <?php echo $email; ?><br>
    Pesan: <?php echo $pesan; ?><br>

<p style="margin-top: 24px;">
    <a href="index.php">Kembali ke form</a>
</main>
</body>
</html>
