<?php
include("../connection.php");

// ✅ Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // ✅ Collect and sanitize input
    $username   = trim($_POST['username']);
    $password   = trim($_POST['password']);
    $firstname  = trim($_POST['firstname']);
    $middlename = trim($_POST['middlename']);
    $lastname   = trim($_POST['lastname']);
    $email      = trim($_POST['email']);
    $birthdate  = $_POST['birthdate'];
    $address    = trim($_POST['address']);
    $contact    = trim($_POST['contact']);
    $gender     = $_POST['gender'];
    $role       = $_POST['roles'];  // from <select name="roles">

    // ✅ Default level & expertise
    $level = '';
    $expertise = '';

    // ✅ Role-based fields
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

    // ✅ Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // ✅ Handle image upload
$imagePath = null;
if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
    $targetDir = "images/";
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $imageName = time() . "_" . basename($_FILES['image']['name']);
    $targetFile = $targetDir . $imageName;
    $imagePath = $targetFile;

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
        echo "<script>alert('❌ Image upload failed.');</script>";
        exit();
    }
} else {
    // ✅ Default image if none uploaded
    $imagePath = "images/def.png"; // make sure you have this file
}


    // ✅ Check for duplicate username
    $check = $conn->prepare("SELECT staff_id FROM staff WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<script>alert('⚠️ Username already exists!'); window.history.back();</script>";
        exit();
    }
    $check->close();

    // ✅ Insert new staff into staff table
    $sqlStaff = "INSERT INTO staff 
        (username, password, firstname, middlename, lastname, email, birthdate, address, contact_number, gender, img)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sqlStaff);
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param(
        "sssssssssss",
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
        $imagePath
    );

    if ($stmt->execute()) {
        // ✅ Get staff_id of inserted record
        $staff_id = $conn->insert_id;

        // ✅ Insert into department table
        $sqlDept = "INSERT INTO department (dept_name, staff_id, role, level, expertise)
                    VALUES (?, ?, ?, ?, ?)";
        $deptStmt = $conn->prepare($sqlDept);
        if ($deptStmt) {
            // You can set a default dept_name like “General” or based on role
            $dept_name = $role . " Department";

            $deptStmt->bind_param("sisss", $dept_name, $staff_id, $role, $level, $expertise);
            $deptStmt->execute();
            $deptStmt->close();
        }

        echo "<script>alert('✅ Staff and department record added successfully!'); 
              window.location.href='adminpage.php?section=staff';</script>";
    } else {
        echo "<script>alert('❌ Error inserting staff: {$stmt->error}');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
