<?php
session_start();
include("../connection.php");

// Only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST['id'];
    $category = trim($_POST['category']);
    $url = trim($_POST['url']);

    // Validate inputs
    if (empty($id) || empty($category) && empty($url)) {
        echo "<script>alert('⚠️ Please fill in all fields.'); window.history.back();</script>";
        exit();
    }

    // Update lesson
    $stmt = $conn->prepare("UPDATE training SET category = ?, url = ? WHERE id = ?");
    $stmt->bind_param("ssi", $category, $url, $id);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Lesson updated successfully!'); window.location.href='adminpage.php?section=training';</script>";
    } else {
        echo "<script>alert('❌ Failed to update lesson.'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
