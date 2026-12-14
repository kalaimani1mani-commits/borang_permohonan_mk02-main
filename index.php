<?php
session_start();

$error = $_SESSION['error'] ?? [];
unset($_SESSION['error']);

$success = $_SESSION['success'] ?? '';
unset($_SESSION['success']);

$jenis = $_GET['jenis'] ?? '';

$nama = '';
$telefon = '';
$email = '';
$jawatan = '';
$kelayakan = '';

if ($jenis == "session") {

    if (isset($_SESSION['permohonan'])) {

        $nama = $_SESSION['permohonan']['nama'];
        $telefon = $_SESSION['permohonan']['telefon'];
        $email = $_SESSION['permohonan']['email'];
        $jawatan = $_SESSION['permohonan']['jawatan'];
        $kelayakan = $_SESSION['permohonan']['kelayakan'];
    }
}

elseif ($jenis == "cookies") {

    $nama = $_COOKIE['nama'] ?? '';
    $telefon = $_COOKIE['telefon'] ?? '';
    $email = $_COOKIE['email'] ?? '';
    $jawatan = $_COOKIE['jawatan'] ?? '';
    $kelayakan = $_COOKIE['kelayakan'] ?? '';
}

elseif ($jenis == "mysql") {

    $id = $_SESSION['permohonan_id'] ?? 0;

    $conn = new mysqli(
        "localhost",
        "root",
        "",
        "borang_kerja"
    );

    if (!$conn->connect_error && $id) {

        $stmt = $conn->prepare(
            "SELECT * FROM permohonan WHERE id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {

            $nama = $row['nama'];
            $telefon = $row['telefon'];
            $email = $row['email'];
            $jawatan = $row['jawatan'];
            $kelayakan = $row['kelayakan'];
        }

        $stmt->close();
        $conn->close();
    }
}

