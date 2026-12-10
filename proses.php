<?php
session_start();

// Check whether the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST['nama'] ?? '');
    $ic = trim($_POST['ic'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $tarikh = trim($_POST['tarikh'] ?? '');
    $masa = trim($_POST['masa'] ?? '');
    $sebab = trim($_POST['sebab'] ?? '');

    $errors = [];

    // Validate full name
    if (empty($nama)) {
        $errors['nama'] = "Full name is required.";
    }

    // Validate IC number
    if (!preg_match('/^[0-9]{12}$/', $ic)) {
        $errors['ic'] = "IC number must contain exactly 12 digits.";
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Please enter a valid email address.";
    }

    // Validate other required fields
    if (empty($tarikh)) {
        $errors['tarikh'] = "Date is required.";
    }

    if (empty($masa)) {
        $errors['masa'] = "Time is required.";
    }

    if (empty($sebab)) {
        $errors['sebab'] = "Reason is required.";
    }

    // If validation fails
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
        header("Location: index.php");
        exit();
    }

    // Save data in Session
    $_SESSION['form_data'] = $_POST;

    // Save data in Cookies for 30 days
    setcookie("nama", $nama, time() + (86400 * 30), "/");
    setcookie("ic", $ic, time() + (86400 * 30), "/");
    setcookie("email", $email, time() + (86400 * 30), "/");
    setcookie("tarikh", $tarikh, time() + (86400 * 30), "/");
    setcookie("masa", $masa, time() + (86400 * 30), "/");
    setcookie("sebab", $sebab, time() + (86400 * 30), "/");

    // Connect to MySQL
    $conn = new mysqli("localhost", "root", "", "borang_permohonan");

    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }

    // Check whether a record already exists
    $result = $conn->query("SELECT id FROM permohonan LIMIT 1");

    if ($result->num_rows > 0) {

        // Update existing record
        $row = $result->fetch_assoc();
        $id = $row['id'];

        $stmt = $conn->prepare(
            "UPDATE permohonan
             SET nama=?, ic=?, email=?, tarikh=?, masa=?, sebab=?
             WHERE id=?"
        );

        $stmt->bind_param(
            "ssssssi",
            $nama, $ic, $email, $tarikh, $masa, $sebab, $id
        );

    } else {

        // Insert first record
        $stmt = $conn->prepare(
            "INSERT INTO permohonan
             (nama, ic, email, tarikh, masa, sebab)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssssss",
            $nama, $ic, $email, $tarikh, $masa, $sebab
        );
    }

    if (!$stmt->execute()) {
        die("Database save failed: " . $stmt->error);
    }

    $stmt->close();
    $conn->close();

    header("Location: index.php");
    exit();
}
?>