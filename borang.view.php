<?php
session_start();

$nama      = trim($_POST['nama'] ?? '');
$telefon   = trim($_POST['telefon'] ?? '');
$email     = trim($_POST['email'] ?? '');
$jawatan   = trim($_POST['jawatan'] ?? '');
$kelayakan = trim($_POST['kelayakan'] ?? '');

$error = [];

if(empty($nama)){
    $error['nama'] = "*Sila masukkan nama.";
}

if(empty($telefon)){
    $error['telefon'] = "*Sila masukkan nombor telefon.";
}

if(empty($email)){
    $error['email'] = "*Sila masukkan email.";
}

if(empty($jawatan)){
    $error['jawatan'] = "*Sila masukkan jawatan.";
}

if(empty($kelayakan)){
    $error['kelayakan'] = "*Sila pilih kelayakan akademik.";
}

if(!empty($error))
{
    $_SESSION['error'] = $error;

    header("Location:index.php");
    exit();
}

$data = [
    'nama' => $nama,
    'telefon' => $telefon,
    'email' => $email,
    'jawatan' => $jawatan,
    'kelayakan' => $kelayakan
];

// Session
$_SESSION['permohonan'] = $data;

// Cookies (5 minit)
$expiration = time() + (5 * 60);

setcookie("nama", $nama, $expiration, "/");
setcookie("telefon", $telefon, $expiration, "/");
setcookie("email", $email, $expiration, "/");
setcookie("jawatan", $jawatan, $expiration, "/");
setcookie("kelayakan", $kelayakan, $expiration, "/");

// MySQL (hanya 1 rekod)
$conn = new mysqli(
    "localhost",
    "root",
    "",
    "borang_kerja"
);

if (!$conn->connect_error)
{
    // Semak sama ada sudah ada rekod dalam jadual
    $result = $conn->query(
        "SELECT id FROM permohonan ORDER BY id ASC LIMIT 1"
    );

    if ($result && $result->num_rows > 0) {

        // Rekod sudah ada → UPDATE
        $row = $result->fetch_assoc();
        $id = (int) $row['id'];

        $stmt = $conn->prepare(
            "UPDATE permohonan
             SET nama = ?, telefon = ?, email = ?, jawatan = ?, kelayakan = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "sssssi",
            $nama,
            $telefon,
            $email,
            $jawatan,
            $kelayakan,
            $id
        );

    } else {

        // Jadual kosong → INSERT
        $stmt = $conn->prepare(
            "INSERT INTO permohonan
            (nama, telefon, email, jawatan, kelayakan)
            VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssss",
            $nama,
            $telefon,
            $email,
            $jawatan,
            $kelayakan
        );
    }

    $stmt->execute();
    $stmt->close();
    $conn->close();
}

$_SESSION['success'] = "Permohonan berjaya dihantar.";

header("Location:index.php?jenis=session");
exit();
?>