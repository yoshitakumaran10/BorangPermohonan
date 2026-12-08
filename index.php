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
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Borang Permohonan Cuti Kecemasan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4 mb-5">

    <!-- Three buttons -->
    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="index.php?sumber=session"
           class="btn btn-primary">
            Session
        </a>

        <a href="index.php?sumber=cookies"
           class="btn btn-success">
            Cookies
        </a>

        <a href="index.php?sumber=mysql"
           class="btn btn-warning">
            MySQL
        </a>

    </div>

    <div class="card shadow">

        <div class="card-body p-4">

            <h3 class="text-center mb-4">
                BORANG PERMOHONAN CUTI KECEMASAN
            </h3>

            <?php if ($message != ""): ?>
                <div class="alert alert-info">
                    <?= e($message) ?>
                </div>
            <?php endif; ?>

            <form action="proses.php" method="POST">

                <!-- Nama -->
                <div class="mb-3">

                    <label class="form-label">
                        Nama Penuh <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="nama_penuh"
                           class="form-control"
                           value="<?= e($data['nama_penuh']) ?>">

                    <div class="text-danger">
                        <?= e($errors['nama_penuh'] ?? '') ?>
                    </div>

                </div>

                <!-- IC -->
                <div class="mb-3">

                    <label class="form-label">
                        No. Kad Pengenalan <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="no_ic"
                           class="form-control"
                           maxlength="12"
                           value="<?= e($data['no_ic']) ?>">

                    <div class="text-danger">
                        <?= e($errors['no_ic'] ?? '') ?>
                    </div>

                </div>

                <!-- Matric -->
                <div class="mb-3">

                    <label class="form-label">
                        No. Matrik <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="no_matrik"
                           class="form-control"
                           value="<?= e($data['no_matrik']) ?>">

                    <div class="text-danger">
                        <?= e($errors['no_matrik'] ?? '') ?>
                    </div>

                </div>

                <!-- Class -->
                <div class="mb-3">

                    <label class="form-label">
                        Kelas <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="kelas"
                           class="form-control"
                           value="<?= e($data['kelas']) ?>">

                    <div class="text-danger">
                        <?= e($errors['kelas'] ?? '') ?>
                    </div>

                </div>

                <!-- Email -->
                <div class="mb-3">

                    <label class="form-label">
                        Alamat E-mel <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="email"
                           class="form-control"
                           value="<?= e($data['email']) ?>">

                    <div class="text-danger">
                        <?= e($errors['email'] ?? '') ?>
                    </div>

                </div>

                <!-- Date -->
                <div class="mb-3">

                    <label class="form-label">
                        Tarikh Cuti <span class="text-danger">*</span>
                    </label>

                    <input type="date"
                           name="tarikh_cuti"
                           class="form-control"
                           value="<?= e($data['tarikh_cuti']) ?>">

                    <div class="text-danger">
                        <?= e($errors['tarikh_cuti'] ?? '') ?>
                    </div>

                </div>

                <!-- Duration -->
                <div class="mb-3">

                    <label class="form-label">
                        Tempoh Cuti (Hari) <span class="text-danger">*</span>
                    </label>

                    <input type="number"
                           name="tempoh_cuti"
                           class="form-control"
                           min="1"
                           value="<?= e($data['tempoh_cuti']) ?>">

                    <div class="text-danger">
                        <?= e($errors['tempoh_cuti'] ?? '') ?>
                    </div>

                </div>

                <!-- Reason -->
                <div class="mb-3">

                    <label class="form-label">
                        Sebab Permohonan <span class="text-danger">*</span>
                    </label>

                    <textarea name="sebab"
                              class="form-control"
                              rows="4"><?= e($data['sebab']) ?></textarea>

                    <div class="text-danger">
                        <?= e($errors['sebab'] ?? '') ?>
                    </div>

                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Submit
                </button>

            </form>

        </div>
    </div>

</div>

</body>
</html>