<?php
session_start();
<<<<<<< HEAD

$data = $_SESSION['form_data'] ?? [];
$errors = $_SESSION['errors'] ?? [];

unset($_SESSION['errors']);
?>

=======
?>
>>>>>>> b731844901d33343acc2952a8500f8f1ab27db4b
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan</title>
<<<<<<< HEAD

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

=======
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
>>>>>>> b731844901d33343acc2952a8500f8f1ab27db4b
<body>

<div class="container mt-4">

    <div class="d-flex justify-content-end gap-2 mb-4">
<<<<<<< HEAD
        <a href="?view=session" class="btn btn-primary">Session</a>
        <a href="?view=cookies" class="btn btn-success">Cookies</a>
        <a href="?view=mysql" class="btn btn-dark">MySQL</a>
=======
        <button type="button" class="btn btn-primary">Session</button>
        <button type="button" class="btn btn-success">Cookies</button>
        <button type="button" class="btn btn-dark">MySQL</button>
>>>>>>> b731844901d33343acc2952a8500f8f1ab27db4b
    </div>

    <h2 class="text-center mb-4">BORANG PERMOHONAN</h2>

<<<<<<< HEAD
    <form action="proses.php" method="POST">

        <div class="mb-3">
            <label class="form-label">
                Nama Penuh <span class="text-danger">*</span>
            </label>
            <input type="text" name="nama" class="form-control"
                value="<?= htmlspecialchars($data['nama'] ?? '') ?>">
            <div class="text-danger">
                <?= $errors['nama'] ?? '' ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                No. Kad Pengenalan <span class="text-danger">*</span>
            </label>
            <input type="text" name="ic" class="form-control"
                value="<?= htmlspecialchars($data['ic'] ?? '') ?>">
            <div class="text-danger">
                <?= $errors['ic'] ?? '' ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                E-mel <span class="text-danger">*</span>
            </label>
            <input type="email" name="email" class="form-control"
                value="<?= htmlspecialchars($data['email'] ?? '') ?>">
            <div class="text-danger">
                <?= $errors['email'] ?? '' ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Tarikh Permohonan <span class="text-danger">*</span>
            </label>
            <input type="date" name="tarikh" class="form-control"
                value="<?= htmlspecialchars($data['tarikh'] ?? '') ?>">
            <div class="text-danger">
                <?= $errors['tarikh'] ?? '' ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Masa Keluar <span class="text-danger">*</span>
            </label>
            <input type="time" name="masa" class="form-control"
                value="<?= htmlspecialchars($data['masa'] ?? '') ?>">
            <div class="text-danger">
                <?= $errors['masa'] ?? '' ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Sebab Permohonan <span class="text-danger">*</span>
            </label>
            <textarea name="sebab" class="form-control" rows="3"><?= htmlspecialchars($data['sebab'] ?? '') ?></textarea>
            <div class="text-danger">
                <?= $errors['sebab'] ?? '' ?>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            Submit
        </button>

    </form>

=======
>>>>>>> b731844901d33343acc2952a8500f8f1ab27db4b
</div>

</body>
</html>