<?php
session_start();
include("../connection.php");

// Only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $category = trim($_POST['category']);
    $url = trim($_POST['url']);

    if (empty($category) || empty($url)) {
        echo "<script>alert('⚠️ Please fill in all fields.'); window.history.back();</script>";
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO training (category, url) VALUES (?, ?)");
    $stmt->bind_param("ss", $category, $url);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Lesson added successfully!'); window.location.href='adminpage.php?section=training';</script>";
    } else {
        echo "<script>alert('❌ Error while saving lesson.'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
