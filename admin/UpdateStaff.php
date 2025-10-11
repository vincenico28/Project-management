<?php
include("../connection.php");

// ✅ Check database connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ Ensure required fields exist
if (
    isset($_POST['id'], $_POST['roles'], $_POST['username'], $_POST['firstname'], 
          $_POST['middlename'], $_POST['lastname'], $_POST['email'], $_POST['birthdate'], 
          $_POST['address'], $_POST['contact'], $_POST['gender'])
) {
    // 🧩 Collect data
    $staff_id   = $_POST['id'];
    $role       = $_POST['roles'];
    $username   = trim($_POST['username']);
    $password   = trim($_POST['password']); // may be empty if not changing
    $firstname  = trim($_POST['firstname']);
    $middlename = trim($_POST['middlename']);
    $lastname   = trim($_POST['lastname']);
    $email      = trim($_POST['email']);
    $birthdate  = $_POST['birthdate'];
    $address    = trim($_POST['address']);
    $contact    = trim($_POST['contact']);
    $gender     = $_POST['gender'];

    // 🧩 Determine Level & Expertise based on role
    $level = "";
    $expertise = "";

    switch ($role) {
        case "Doctor":
            $level = $_POST['level_doctor'] ?? '';
            $expertise = $_POST['expertise_doctor'] ?? '';
            break;
        case "Nurse":
            $level = $_POST['level_nurse'] ?? '';
            $expertise = $_POST['expertise_nurse'] ?? '';
            break;
        case "Laboratory Staff":
            $level = $_POST['level_lab'] ?? '';
            $expertise = $_POST['expertise_lab'] ?? '';
            break;
        case "Pharmacist":
            $level = $_POST['level_pharma'] ?? '';
            $expertise = $_POST['expertise_pharma'] ?? '';
            break;
        case "HR":
            $level = $_POST['level_hr'] ?? '';
            $expertise = $_POST['expertise_hr'] ?? '';
            break;
    }

    // 🖼️ Handle image upload (optional)
    $newImagePath = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $targetDir = "images/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $imageName = time() . "_" . preg_replace("/[^A-Za-z0-9\.\-_]/", '', basename($_FILES['image']['name']));
        $targetFile = $targetDir . $imageName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $newImagePath = $targetFile;
        } else {
            echo "<script>alert('❌ Failed to upload image.'); window.history.back();</script>";
            exit();
        }
    }

    // 🧩 Check current staff info (to retain old password/image if not updated)
    $checkStaff = $conn->prepare("SELECT password, img FROM staff WHERE staff_id=?");
    $checkStaff->bind_param("i", $staff_id);
    $checkStaff->execute();
    $result = $checkStaff->get_result();
    $current = $result->fetch_assoc();
    $checkStaff->close();

    if (!$current) {
        echo "<script>alert('❌ Staff record not found.'); window.history.back();</script>";
        exit();
    }

    // ✅ Keep old password if not changed
    if (empty($password)) {
        $hashedPassword = $current['password'];
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    }

    // ✅ Keep old image if none uploaded
    $finalImagePath = $newImagePath ?: $current['img'];

    // ✅ Update staff record
    $stmt = $conn->prepare("UPDATE staff 
        SET username=?, password=?, firstname=?, middlename=?, lastname=?, email=?, 
            birthdate=?, address=?, contact_number=?, gender=?, img=?
        WHERE staff_id=?");

    $stmt->bind_param(
        "sssssssssssi",
        $username,
        $hashedPassword,
        $firstname,
        $middlename,
        $lastname,
        $email,
        $birthdate,
        $address,
        $contact,
        $gender,
        $finalImagePath,
        $staff_id
    );

    if ($stmt->execute()) {
        $stmt->close();

        // ✅ Update or insert department
        $checkDept = $conn->prepare("SELECT dept_id FROM department WHERE staff_id=?");
        $checkDept->bind_param("i", $staff_id);
        $checkDept->execute();
        $checkDept->store_result();

        $dept_name = $role . " Department";

        if ($checkDept->num_rows > 0) {
            // Update
            $updateDept = $conn->prepare("UPDATE department 
                SET dept_name=?, role=?, level=?, expertise=? 
                WHERE staff_id=?");
            $updateDept->bind_param("ssssi", $dept_name, $role, $level, $expertise, $staff_id);
            $updateDept->execute();
            $updateDept->close();
        } else {
            // Insert
            $insertDept = $conn->prepare("INSERT INTO department (dept_name, staff_id, role, level, expertise) 
                                          VALUES (?, ?, ?, ?, ?)");
            $insertDept->bind_param("sisss", $dept_name, $staff_id, $role, $level, $expertise);
            $insertDept->execute();
            $insertDept->close();
        }

        $checkDept->close();

        echo "<script>alert('✅ Staff record updated successfully!'); 
              window.location.href='adminpage.php?section=staff';</script>";
    } else {
        echo "<script>alert('❌ Database update failed: {$stmt->error}');</script>";
    }

    $stmt->close();
} else {
    echo "<script>alert('⚠️ Please fill all required fields.');</script>";
}

$conn->close();
?>
