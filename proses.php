<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "db_permohonan");
if (!$conn) {
    die("Sambungan database gagal: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");


if (isset($_POST['papar'])) {
    $pilihan = $_POST['papar'];
    $fields = ['name', 'ic', 'emel'];
    $data = [];

    if ($pilihan === 'session') {
        foreach ($fields as $field) {
            $data[$field] = $_SESSION[$field] ?? '';
        }
        $_SESSION['message'] = "Data berjaya dipaparkan daripada Session.";
    } elseif ($pilihan === 'cookies') {
        foreach ($fields as $field) {
            $data[$field] = $_COOKIE[$field] ?? '';
        }
        $_SESSION['message'] = "Data berjaya dipaparkan daripada Cookies.";
    } elseif ($pilihan === 'mysql') {
        $result = mysqli_query($conn, "SELECT name, ic, emel FROM permohonan ORDER BY id DESC LIMIT 1");
        if ($result && ($row = mysqli_fetch_assoc($result))) {
            foreach ($fields as $field) {
                $data[$field] = $row[$field] ?? '';
            }
            $_SESSION['message'] = "Data berjaya dipaparkan daripada MySQL.";
        } else {
            $_SESSION['message'] = "Tiada rekod dijumpai dalam MySQL.";
        }
    } else {
        $_SESSION['message'] = "Pilihan tidak sah.";
    }

    foreach ($fields as $field) {
        $_SESSION['paparan_' . $field] = $data[$field] ?? '';
    }

    mysqli_close($conn);
    header("Location: index.php");
    exit();
}


if (isset($_POST['submit'])) {
    $name = trim($_POST['name'] ?? '');
    $ic   = trim($_POST['ic'] ?? '');
    $emel = trim($_POST['emel'] ?? '');

    $errors = [];

    if ($name === '') {
        $errors['name'] = "Please enter your full name";
    }

    if ($ic === '') {
        $errors['ic'] = "Please enter your identity card number";
    } elseif (!ctype_digit($ic)) {
        $errors['ic'] = "Identity card number must contain digits only";
    } elseif (strlen($ic) !== 12) {
        $errors['ic'] = "Identity card number must be 12 digits";
    }

    if ($emel === '') {
        $errors['emel'] = "Please enter your email";
    } elseif (!filter_var($emel, FILTER_VALIDATE_EMAIL)) {
        $errors['emel'] = "Your email is incomplete";
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['message'] = "Sila lengkapkan maklumat yang diperlukan.";
        $_SESSION['paparan_name'] = $name;
        $_SESSION['paparan_ic']   = $ic;
        $_SESSION['paparan_emel'] = $emel;

        mysqli_close($conn);
        header("Location: index.php");
        exit();
    }

    
    $check = mysqli_query($conn, "SELECT id FROM permohonan ORDER BY id DESC LIMIT 1");
    $row = $check ? mysqli_fetch_assoc($check) : null;

    if ($row) {
        $id = (int)$row['id'];
        $sql = "UPDATE permohonan SET name = ?, ic = ?, emel = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssi", $name, $ic, $emel, $id);
    } else {
        $sql = "INSERT INTO permohonan (name, ic, emel) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sss", $name, $ic, $emel);
    }

    if ($stmt && mysqli_stmt_execute($stmt)) {
        $_SESSION['name'] = $name;
        $_SESSION['ic']   = $ic;
        $_SESSION['emel'] = $emel;

        setcookie("name", $name, time() + 60, "/");
        setcookie("ic", $ic, time() + 60, "/");
        setcookie("emel", $emel, time() + 60, "/");

        $_SESSION['paparan_name'] = $name;
        $_SESSION['paparan_ic']   = $ic;
        $_SESSION['paparan_emel'] = $emel;

        $_SESSION['message'] = "Permohonan berjaya disimpan dan dikemas kini.";
    } else {
        $_SESSION['message'] = "Ralat database: " . ($stmt ? mysqli_stmt_error($stmt) : mysqli_error($conn));
    }

    if ($stmt) {
        mysqli_stmt_close($stmt);
    }
    mysqli_close($conn);

    header("Location: index.php");
    exit();
}

mysqli_close($conn);
header("Location: index.php");
exit();