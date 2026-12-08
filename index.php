
<?php
session_start();

// Default form data
$data = [
    "nama_penuh" => "",
    "no_ic" => "",
    "no_matrik" => "",
    "kelas" => "",
    "email" => "",
    "tarikh_cuti" => "",
    "tempoh_cuti" => "",
    "sebab" => ""
];

$sumber = $_GET['sumber'] ?? "";
$message = "";
$errors = $_SESSION['errors'] ?? [];

unset($_SESSION['errors']);

// Database connection
function connectDB() {
    $conn = mysqli_connect("localhost", "root", "", "permohonan_cuti");

    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    return $conn;
}

// SESSION
if ($sumber == "session") {
    if (isset($_SESSION['permohonan'])) {
        $data = array_merge($data, $_SESSION['permohonan']);
        $message = "Data berjaya dipaparkan daripada Session.";
    } else {
        $message = "Tiada data dalam Session.";
    }
}

// COOKIES
elseif ($sumber == "cookies") {
    if (isset($_COOKIE['permohonan'])) {
        $cookieData = json_decode($_COOKIE['permohonan'], true);

        if (is_array($cookieData)) {
            $data = array_merge($data, $cookieData);
            $message = "Data berjaya dipaparkan daripada Cookies.";
        } else {
            $message = "Data Cookies tidak sah.";
        }
    } else {
        $message = "Tiada data dalam Cookies atau Cookies telah tamat tempoh.";
    }
}

// MYSQL
elseif ($sumber == "mysql") {
    $conn = connectDB();

    $sql = "SELECT * FROM permohonan WHERE id = 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $data = array_merge($data, $row);
        $message = "Data berjaya dipaparkan daripada MySQL.";
    } else {
        $message = "Tiada data dijumpai dalam MySQL.";
    }

    mysqli_close($conn);
}

// Preserve form data after validation error
if (isset($_SESSION['form_data'])) {
    $data = array_merge($data, $_SESSION['form_data']);
    unset($_SESSION['form_data']);
}

// Safe output
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Load the HTML interface
require 'borang.view.php';
