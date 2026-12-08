
<?php
session_start();

// Accept POST only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

// Get submitted data
$data = [
    "nama_penuh" => trim($_POST['nama_penuh'] ?? ''),
    "no_ic" => trim($_POST['no_ic'] ?? ''),
    "no_matrik" => trim($_POST['no_matrik'] ?? ''),
    "kelas" => trim($_POST['kelas'] ?? ''),
    "email" => trim($_POST['email'] ?? ''),
    "tarikh_cuti" => trim($_POST['tarikh_cuti'] ?? ''),
    "tempoh_cuti" => trim($_POST['tempoh_cuti'] ?? ''),
    "sebab" => trim($_POST['sebab'] ?? '')
];

// Validation
$errors = [];

if ($data['nama_penuh'] == '') {
    $errors['nama_penuh'] = "Sila isi nama penuh anda.";
}

if ($data['no_ic'] == '') {
    $errors['no_ic'] = "Sila isi nombor kad pengenalan.";
} elseif (!ctype_digit($data['no_ic'])) {
    $errors['no_ic'] = "Nombor kad pengenalan mestilah angka sahaja.";
} elseif (strlen($data['no_ic']) != 12) {
    $errors['no_ic'] = "Nombor kad pengenalan mestilah 12 digit.";
}

if ($data['no_matrik'] == '') {
    $errors['no_matrik'] = "Sila isi nombor matrik.";
}

if ($data['kelas'] == '') {
    $errors['kelas'] = "Sila isi kelas anda.";
}

if ($data['email'] == '') {
    $errors['email'] = "Sila isi alamat e-mel anda.";
} elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "E-mel anda tidak lengkap atau tidak sah.";
}

if ($data['tarikh_cuti'] == '') {
    $errors['tarikh_cuti'] = "Sila pilih tarikh cuti.";
} else {
    $date = DateTime::createFromFormat('!Y-m-d', $data['tarikh_cuti']);

    if (!$date || $date->format('Y-m-d') !== $data['tarikh_cuti']) {
        $errors['tarikh_cuti'] = "Tarikh cuti tidak sah.";
    }
}

if ($data['tempoh_cuti'] == '') {
    $errors['tempoh_cuti'] = "Sila isi tempoh cuti.";
} elseif (!ctype_digit($data['tempoh_cuti']) || (int)$data['tempoh_cuti'] < 1) {
    $errors['tempoh_cuti'] = "Tempoh cuti mestilah sekurang-kurangnya 1 hari.";
}

if ($data['sebab'] == '') {
    $errors['sebab'] = "Sila nyatakan sebab permohonan.";
}

// Return to form if errors exist
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;
    $_SESSION['form_data'] = $data;

    header("Location: index.php");
    exit();
}

// Database connection
$conn = mysqli_connect("localhost", "root", "", "permohonan_cuti");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Check existing record
$check = mysqli_query($conn, "SELECT id FROM permohonan WHERE id = 1");

if (!$check) {
    die("Database query failed: " . mysqli_error($conn));
}

// Prepare SQL
if (mysqli_num_rows($check) > 0) {

    // UPDATE existing data
    $sql = "UPDATE permohonan SET
            nama_penuh = ?,
            no_ic = ?,
            no_matrik = ?,
            kelas = ?,
            email = ?,
            tarikh_cuti = ?,
            tempoh_cuti = ?,
            sebab = ?
            WHERE id = 1";

} else {

    // INSERT first data
    $sql = "INSERT INTO permohonan
            (id, nama_penuh, no_ic, no_matrik, kelas,
             email, tarikh_cuti, tempoh_cuti, sebab)
            VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?)";
}

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("SQL preparation failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "ssssssis",
    $data['nama_penuh'],
    $data['no_ic'],
    $data['no_matrik'],
    $data['kelas'],
    $data['email'],
    $data['tarikh_cuti'],
    $data['tempoh_cuti'],
    $data['sebab']
);

// Execute SQL
if (!mysqli_stmt_execute($stmt)) {
    die("Save failed: " . mysqli_stmt_error($stmt));
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

// Save into Session
$_SESSION['permohonan'] = $data;

// Save into Cookies (2 minutes)
setcookie("permohonan", json_encode($data), time() + 120, "/");

// Redirect to form
header("Location: index.php?sumber=session");
exit();
?>
