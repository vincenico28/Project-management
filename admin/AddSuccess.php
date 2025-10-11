<?php
session_start();
include("../connection.php");

// Restrict to admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $staff_id   = $_POST['staff_id'];
    $potential  = $_POST['potential'];
    $performance = $_POST['performance'];

    if (empty($staff_id) || empty($potential) || empty($performance)) {
        echo "<script>alert('⚠️ Please fill all fields.'); window.history.back();</script>";
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO success (staff_id, potential, performance) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $staff_id, $potential, $performance);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Success record added successfully!'); window.location.href='adminsuccess.php?section=success';</script>";
    } else {
        echo "<script>alert('❌ Database error. Try again.'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
