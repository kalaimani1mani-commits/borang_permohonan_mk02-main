
<?php
session_start();

$conn = new mysqli("localhost", "root", "", "Taman_Hutan");
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Sambungan MySQL gagal: " . $conn->connect_error);
}

function e($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

$view = $_GET["view"] ?? "session";

if (!in_array($view, ["session", "cookies", "mysql"], true)) {
    $view = "session";
}

$data = [
    "nama" => "",
    "no_Telefon" => "",
    "Umur" => "",
    "tarikh_mula" => "",
    "tarikh_akhir" => "",
    "sebab" => ""
];

// Paparan Session
if ($view === "session" && isset($_SESSION["permohonan"])) {
    $data = array_merge($data, $_SESSION["permohonan"]);
}

// Paparan Cookies
if ($view === "cookies" && isset($_COOKIE["permohonan"])) {
    $cookieData = json_decode($_COOKIE["permohonan"], true);

    if (is_array($cookieData)) {
        $data = array_merge($data, $cookieData);
    }
}

// Paparan MySQL
if ($view === "mysql") {
    $result = $conn->query(
        "SELECT * FROM permohonan_kerja_hutan ORDER BY id ASC LIMIT 1"
    );

    if (!$result) {
        die("Ralat MySQL: " . $conn->error);
    }

    if ($result->num_rows > 0) {
        $data = array_merge($data, $result->fetch_assoc());
    }
}

// Ambil mesej ralat dan data lama
$errors = $_SESSION["errors"] ?? [];
$old = $_SESSION["old"] ?? [];
$success = $_SESSION["success"] ?? "";

unset(
    $_SESSION["errors"],
    $_SESSION["old"],
    $_SESSION["success"]
);

if (!empty($old)) {
    $data = array_merge($data, $old);
}

require 'borang.view.php';

$conn->close();
