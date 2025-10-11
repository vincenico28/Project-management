<?php
include("../connection.php");

// ✅ Check if data is received
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $staff_id = $_POST['staff_id'] ?? null;
    $performance = $_POST['performance'] ?? '';
    $potential = $_POST['potential'] ?? '';

    // ✅ Validate required fields
    if (empty($staff_id) || empty($performance) || empty($potential)) {
        die("Error: Missing required fields.");
    }

    // ✅ Check if success record already exists
    $check_sql = "SELECT success_id FROM success WHERE staff_id = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("i", $staff_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // ✅ Record exists → update it
        $update_sql = "UPDATE success SET potential = ?, performance = ? WHERE staff_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("ssi", $potential, $performance, $staff_id);
        $update_stmt->execute();

        if ($update_stmt->affected_rows > 0) {
            echo "<script>alert('✅ Success record updated successfully!'); window.location.href='adminpage.php#succession';</script>";
        } else {
            echo "<script>alert('⚠️ No changes made.'); window.location.href='adminpage.php#succession';</script>";
        }
        $update_stmt->close();
    } else {
        // ✅ Record doesn’t exist → insert new one
        $insert_sql = "INSERT INTO success (staff_id, potential, performance) VALUES (?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("iss", $staff_id, $potential, $performance);
        $insert_stmt->execute();

        if ($insert_stmt->affected_rows > 0) {
            echo "<script>alert('✅ Success record added successfully!'); window.location.href='adminpage.php#succession';</script>";
        } else {
            echo "<script>alert('❌ Failed to add record.'); window.location.href='adminpage.php#succession';</script>";
        }
        $insert_stmt->close();
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}
?>
