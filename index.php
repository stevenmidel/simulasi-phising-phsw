<?php

include "config/koneksi.php";

// Cek parameter ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID peserta tidak ditemukan.");
}

$id = (int) $_GET['id'];

// Cari peserta
$query = $conn->prepare("SELECT * FROM peserta WHERE id = ?");
$query->bind_param("i", $id);
$query->execute();
$result = $query->get_result();

if ($result->num_rows == 0) {
    die("Peserta tidak ditemukan.");
}

$peserta = $result->fetch_assoc();

// Ambil informasi pengunjung
$ipAddress = $_SERVER['REMOTE_ADDR'];
$userAgent = $_SERVER['HTTP_USER_AGENT'];

// Tambah jumlah buka setiap halaman diakses
$counter = $conn->prepare("
    UPDATE peserta
    SET jumlah_buka = jumlah_buka + 1
    WHERE id = ?
");
$counter->bind_param("i", $id);
$counter->execute();

// Update status hanya saat pertama kali membuka link
if ($peserta['status'] == "Belum Klik") {

    $update = $conn->prepare("
        UPDATE peserta
        SET
            status = 'Sudah Klik',
            waktu_klik = NOW(),
            ip_address = ?,
            user_agent = ?
        WHERE id = ?
    ");

    $update->bind_param(
        "ssi",
        $ipAddress,
        $userAgent,
        $id
    );

    $update->execute();
}

?>
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Simulasi Phishing - Primaya Hospital</title>

    <link rel="stylesheet" href="assets/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

    <div class="background-animation"></div>

    <div class="container">

        <div class="icon">
            <i class="fa-solid fa-shield-halved"></i>
        </div>

        <span class="badge">
            SIMULASI CYBER SECURITY
        </span>

        <h1>Anda Baru Saja Mengikuti Simulasi Phishing</h1>

        <h3>
            Halo,
            <?= htmlspecialchars($peserta['nama']) ?>
        </h3>

        <p class="desc">

            Link yang Anda buka merupakan bagian dari simulasi phishing
            yang diselenggarakan oleh Tim IT Primaya Hospital Inco Sorowako.

        </p>

        <div class="warning">

            <i class="fa-solid fa-triangle-exclamation"></i>

            <div>

                <strong>Mengapa Anda melihat halaman ini?</strong>

                <p>

                    Sistem kami mendeteksi bahwa Anda membuka tautan simulasi phishing.
                    Aktivitas tersebut telah dicatat sebagai bagian dari evaluasi
                    tingkat kewaspadaan keamanan informasi.

                </p>

            </div>

        </div>

        <div class="tips">

            <h2>
                Tips Menghindari Phishing
            </h2>

            <ul>

                <li>
                    <i class="fa-solid fa-circle-check"></i>
                    Selalu periks identitas pengirim.
                </li>

                <li>
                    <i class="fa-solid fa-circle-check"></i>
                    Jangan mudah mengklik link yang tidak dikenal.
                </li>

                <li>
                    <i class="fa-solid fa-circle-check"></i>
                    Pastikan URL mengarah ke website resmi.
                </li>

                <li>
                    <i class="fa-solid fa-circle-check"></i>
                    Jangan memberikan password maupun OTP.
                </li>

                <li>
                    <i class="fa-solid fa-circle-check"></i>
                    Laporkan email mencurigakan kepada Tim IT.
                </li>

            </ul>

        </div>

        <div class="footer">

            <i class="fa-solid fa-lock"></i>

            Keamanan informasi dimulai dari kewaspadaan setiap pengguna.

        </div>

    </div>

</body>

</html>