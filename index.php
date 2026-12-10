<?php
session_start();

$fields = ['nama', 'ic', 'email', 'tarikh', 'masa', 'sebab'];

$data = $_SESSION['form_data'] ?? [];
$errors = $_SESSION['errors'] ?? [];

unset($_SESSION['errors']);

$view = $_GET['view'] ?? '';

if ($view === 'session') {
    $data = $_SESSION['form_data'] ?? [];
}

if ($view === 'cookies') {
    $data = [];

    foreach ($fields as $field) {
        if (isset($_COOKIE[$field])) {
            $data[$field] = $_COOKIE[$field];
        }
    }
}

if ($view === 'mysql') {
    $data = [];

    $conn = new mysqli("localhost", "root", "", "borang_permohonan");

    if (!$conn->connect_error) {
        $result = $conn->query(
            "SELECT nama, ic, email, tarikh, masa, sebab
             FROM permohonan
             LIMIT 1"
        );

        if ($result && $result->num_rows > 0) {
            $data = $result->fetch_assoc();
        }

        $conn->close();
    }
}

function old($data, $field) {
    return htmlspecialchars($data[$field] ?? '', ENT_QUOTES, 'UTF-8');
}

function errorMessage($errors, $field) {
    if (isset($errors[$field])) {
        return '<div class="text-danger">' .
            htmlspecialchars($errors[$field]) .
            '</div>';
    }

    return '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <div class="d-flex justify-content-end gap-2 mb-4">
        <a href="?view=session" class="btn btn-primary">Session</a>
        <a href="?view=cookies" class="btn btn-success">Cookies</a>
        <a href="?view=mysql" class="btn btn-dark">MySQL</a>
    </div>

    <h2 class="text-center mb-4">BORANG PERMOHONAN</h2>

    <form action="proses.php" method="POST">

        <div class="mb-3">
            <label class="form-label">
                Nama Penuh <span class="text-danger">*</span>
            </label>
            <input type="text" name="nama" class="form-control"
                   value="<?php echo old($data, 'nama'); ?>">
            <?php echo errorMessage($errors, 'nama'); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                No. Kad Pengenalan <span class="text-danger">*</span>
            </label>
            <input type="text" name="ic" class="form-control"
                   value="<?php echo old($data, 'ic'); ?>">
            <?php echo errorMessage($errors, 'ic'); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Email <span class="text-danger">*</span>
            </label>
            <input type="email" name="email" class="form-control"
                   value="<?php echo old($data, 'email'); ?>">
            <?php echo errorMessage($errors, 'email'); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Tarikh <span class="text-danger">*</span>
            </label>
            <input type="date" name="tarikh" class="form-control"
                   value="<?php echo old($data, 'tarikh'); ?>">
            <?php echo errorMessage($errors, 'tarikh'); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Masa <span class="text-danger">*</span>
            </label>
            <input type="time" name="masa" class="form-control"
                   value="<?php echo old($data, 'masa'); ?>">
            <?php echo errorMessage($errors, 'masa'); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Sebab Permohonan <span class="text-danger">*</span>
            </label>
            <textarea name="sebab" class="form-control" rows="3"><?php echo old($data, 'sebab'); ?></textarea>
            <?php echo errorMessage($errors, 'sebab'); ?>
        </div>

        <button type="submit" class="btn btn-primary">
            Submit
        </button>

    </form>

</div>

</body>
</html>