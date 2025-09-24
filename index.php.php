<?php
// Simpan file ini misalnya "ulangtahun.php"

// Data orang yang ulang tahun
$nama = "sayaangkuuu";
$tanggal_lahir = "25-09"; // format: dd-mm
$umur = 27; // bisa diganti sesuai umur sekarang

// Ambil tanggal hari ini
$hari_ini = date("d-m");
$tanggal = date("d F Y");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ucapan Ulang Tahun</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background: linear-gradient(to right, #ffecd2, #fcb69f);
            color: #333;
            padding: 50px;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            display: inline-block;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }
        h1 {
            color: #e91e63;
        }
        p {
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div class="card">
        <?php if ($hari_ini == $tanggal_lahir): ?>
            <h1>🎉 Selamat Ulang Tahun, <?php echo $nama; ?>! 🎂</h1>
            <p>25-09 <b><?php echo $tanggal; ?></b></p>
            <p>Semoga di usia ke-17<?php echo $umur; ?> semoga apa yang diimpikan selama ini bisa terkabulkan satu persatu,bahagia selalu sehat selalu dan selalu jadi kepribadian yang lebih baik lagii, semoga hal baik selalu datang dan dimudahkan segala proses nyaa tetap semangatt bubbb pastii bisaa, maaf juga kalau aku belum bisa jadi kayak apa yang septian mau, tapi aku seneng bisa kenal septian,eumm semoga hati septian tetap dilapangkan sama allah untuk segala takdir yang mungkin ga sesuai expektasi,tapii walaupun gitu yakin pasti bakal ada hal yang lebih baik lagi yang allah siapin, maaf yaa gabisa ngerayain langsung tapii i will always support you 💖</p>
        <?php else: ?>
        <?php endif; ?>
    </div>
</body>
</html>
