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

$_SESSION['permohonan'] = $data;

$expiration = time() + (5 * 60);

setcookie("nama", $nama, $expiration, "/");
setcookie("telefon", $telefon, $expiration, "/");
setcookie("email", $email, $expiration, "/");
setcookie("jawatan", $jawatan, $expiration, "/");
setcookie("kelayakan", $kelayakan, $expiration, "/");

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "borang_kerja"
);

if (!$conn->connect_error)
{
    $id = $_SESSION['permohonan_id'] ?? null;

    if ($id) {
        // Rekod sudah ada → UPDATE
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

        $stmt->execute();
    } else {
        // Belum ada → INSERT, kemudian simpan id dalam session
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

        $stmt->execute();

        $_SESSION['permohonan_id'] = $conn->insert_id;
    }

    $stmt->close();
    $conn->close();
}

$_SESSION['success'] = "Permohonan berjaya dihantar.";

header("Location:index.php?jenis=session");
exit();
?>