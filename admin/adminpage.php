<?php
session_start();

// Restrict access to admin only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

include("../connection.php");
?>


<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="admin.css">
<link rel="stylesheet" href="buttons.css">
<link rel="stylesheet" href="table.css">
<link rel="stylesheet" href="popup-content.css">
<link rel="stylesheet" href="image.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
<div class="container full-height">
    <aside class="sidebar">
      <h2>Hospital Management</h2>
      <nav>
        <button class="sidebar-button active" onclick="showSection('dashboard', event)">
          <i class="fa fa-dashboard"></i>
          <span>Dashboard</span>
        </button>
        <button class="sidebar-button" onclick="showSection('staff', event)">
          <i class="fas fa-user-friends"></i>
          <span>Staff</span>
        </button>
        <button class="sidebar-button" onclick="showSection('lesson', event)">
          <i class='fas fa-book-open'></i>
          <span>Lesson</span>
        </button>
        <button class="sidebar-button" onclick="showSection('training', event)">
          <i class='fas fa-dumbbell'></i>
          <span>Training</span>
        </button>
        <button class="sidebar-button" onclick="showSection('succession', event)">
          <i class='fas fa-award'></i>
          <span>Succession</span>
        </button>
        <button class="sidebar-button" onclick="showSection('reports', event)">
          <i class='fas fa-inbox'></i>
          <span>Reports</span>
        </button>
        <button class="sidebar-button" onclick="window.location.href='logout.php';">
          <i class='fas fa-sign-out-alt'></i>
          <span>Logout</span>
        </button>
      </nav>
    </aside>
    <main class="main-content">
      <!-- Dashboard Section -->
      <section id="dashboard" class="section active">
        <h1>Welcome, Admin</h1>
      </section>

      <!-- Staff Section -->
      <section id="staff" class="section hidden">
        <h1>Staff Section</h1>
        <div class="content">
          <div class="add-button">
            <button class="AddStaffButton">
              <i class="fas fa-plus"></i>
              <span>Add Staff</span>
            </button>
            <!-- Search Bar -->
            <div class="search-container">
              <input type="text" id="search" placeholder="Search">
            </div>
          </div>

          <div class="popup-overlay" id="addStaffPopup">
            <div class="popup-content">
              <h2>Add New Staff</h2>
              <h3>Personal Information</h3>
              <form action="AddStaff.php" method="POST" enctype="multipart/form-data" class="staff-form">
                <input type="hidden" name="role" value="user">

                <div class="form-row">
                  <label>Username:</label>
                  <input type="text" name="username" placeholder="Username" required>

                  <label>First Name:</label>
                  <input type="text" name="firstname" placeholder="First Name" required>

                  <label>Middle Name:</label>
                  <input type="text" name="middlename" placeholder="Middle Name" required>
                </div>

                <div class="form-row">
                  <label>Last Name:</label>
                  <input type="text" name="lastname" placeholder="Last Name" required>

                  <label>Password:</label>
                  <input type="password" id="password" placeholder="Create Password"
                        title="Must contain at least 8 characters, including uppercase, lowercase, and a number"
                        pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" name="password">

                  <label>Email:</label>
                  <input type="email" name="email" placeholder="example@hotbox.com" required>
                </div>

                <div class="form-row">
                  <label>Birthdate:</label>
                  <input type="date" name="birthdate" required>

                  <label>Address:</label>
                  <input type="text" name="address" placeholder="Address" required>

                  <label>Contact No.:</label>
                  <input type="tel" name="contact" placeholder="09*********" pattern="[0-9]{11}" required>
                </div>

                <div class="form-row">
                  <label>Image:</label>
                  <input type="file" name="image" accept="image/*">

                  <label>Gender:</label>
                  <select name="gender" required>
                    <option value="" disabled selected>Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                  </select>

                  <div>
                    <!-- empty to balance row -->
                  </div> 
                </div>

                <h3>Department Information</h3>
                <div class="form-row">
                    <label>Department:</label>
                    <select name="dept_name" id="dept_name">
                      <option value="" selected>Select Department</option>
                      <option value="Medicine Department">Medicine Department</option>
                      <option value="Nursing Department">Nursing Department</option>
                      <option value="Laboratory Department">Laboratory Department</option>
                      <option value="Pharmacy Department">Pharmacy Department</option>
                      <option value="HR Department">HR Department</option>
                    </select>
                </div>

                <h3>Role-Level-Expertise</h3>
                <div class="form-row">
                  <label>Role:</label>
                  <select name="roles" id="roles" required>
                    <option value="" selected>Select Role</option>
                    <option value="Doctor">Doctor</option>
                    <option value="Nurse">Nurse</option>
                    <option value="Laboratory Staff">Laboratory Staff</option>
                    <option value="Pharmacist">Pharmacist</option>
                    <option value="HR">HR Staff</option>
                  </select>

                  <!-- Doctor Level -->
                  <div id="DoctorL">
                    <label>Level</label>
                    <select name="level_doctor">
                      <option value="" selected>Select Level</option>
                      <option value="Junior Resident">Junior Resident</option>
                      <option value="Senior Resident">Senior Resident</option>
                      <option value="Specialist">Specialist</option>
                      <option value="Department Head">Department Head</option>
                    </select>
                  </div>

                  <!-- Doctor Expertise -->
                  <div id="Doctor">
                    <label>Expertise:</label>
                    <select name="expertise_doctor">
                      <option value="" disabled selected>Select Expertise</option>
                      <option value="Cardiology">Cardiology</option>
                      <option value="Pediatrics">Pediatrics</option>
                      <option value="Surgery">Surgery</option>
                      <option value="Anesthesiology">Anesthesiology</option>
                      <option value="Internal Medicine">Internal Medicine</option>
                    </select>
                  </div>

                  <!-- Nurse Level -->
                  <div id="NurseL">
                    <label>Level:</label>
                    <select name="level_nurse">
                      <option value="" selected>Select Level</option>
                      <option value="Junior Nurse">Junior Nurse</option>
                      <option value="Senior Nurse">Senior Nurse</option>
                      <option value="Head Nurse">Head Nurse</option>
                      <option value="Chief Nurse">Chief Nurse</option>
                    </select>
                  </div>

                  <!-- Nurse Expertise -->
                  <div id="Nurse">
                    <label>Expertise:</label>
                    <select name="expertise_nurse">
                      <option value="" disabled selected>Select Expertise</option>
                      <option value="ICU Nursing">ICU Nursing</option>
                      <option value="Pediatric Nursing">Pediatric Nursing</option>
                      <option value="Operating Room Nursing">Operating Room Nursing</option>
                      <option value="Emergency Nursing">Emergency Nursing</option>
                      <option value="Oncology Nursing">Oncology Nursing</option>
                    </select>
                  </div>

                  <!-- Laboratory Staff Level -->
                  <div id="LaboratoryStaffL">
                    <label>Level:</label>
                    <select name="level_lab">
                      <option value="" selected>Select Level</option>
                      <option value="Laboratory Assistant">Laboratory Assistant</option>
                      <option value="Medical Technologist">Medical Technologist</option>
                      <option value="Senior Technologist">Senior Technologist</option>
                      <option value="Laboratory Supervisor">Laboratory Supervisor</option>
                    </select>
                  </div>

                  <!-- Laboratory Expertise -->
                  <div id="LaboratoryStaff">
                    <label>Expertise:</label>
                    <select name="expertise_lab">
                      <option value="" disabled selected>Select Expertise</option>
                      <option value="Hematology">Hematology</option>
                      <option value="Microbiology">Microbiology</option>
                      <option value="Clinical Chemistry">Clinical Chemistry</option>
                      <option value="Histopathology">Histopathology</option>
                      <option value="Molecular Diagnostics">Molecular Diagnostics</option>
                    </select>
                  </div>

                  <!-- Pharmacist Level -->
                  <div id="PharmacistL">
                    <label>Level:</label>
                    <select name="level_pharmacist">
                      <option value="" selected>Select Level</option>
                      <option value="Junior Pharmacist">Junior Pharmacist</option>
                      <option value="Senior Pharmacist">Senior Pharmacist</option>
                      <option value="Chief Pharmacist">Chief Pharmacist</option>
                      <option value="Pharmacy Head">Pharmacy Head</option>
                    </select>
                  </div>

                  <!-- Pharmacist Expertise -->
                  <div id="Pharmacist">
                    <label>Expertise:</label>
                    <select name="expertise_pharmacist">
                      <option value="" disabled selected>Select Expertise</option>
                      <option value="Clinical">Clinical</option>
                      <option value="Industrial">Industrial</option>
                      <option value="Dispensing">Dispensing</option>
                    </select>
                  </div>

                  <!-- ✅ HR Staff Level -->
                  <div id="HRL">
                    <label>Level:</label>
                    <select name="level_hr">
                      <option value="" selected>Select Level</option>
                      <option value="HR Assistant">HR Assistant</option>
                      <option value="HR Officer">HR Officer</option>
                      <option value="HR Supervisor">HR Supervisor</option>
                      <option value="HR Manager">HR Manager</option>
                    </select>
                  </div>

                  <!-- ✅ HR Staff Expertise -->
                  <div id="HR">
                    <label>Expertise:</label>
                    <select name="expertise_hr">
                      <option value="" disabled selected>Select Expertise</option>
                      <option value="Recruitment">Recruitment</option>
                      <option value="Payroll">Payroll</option>
                      <option value="Training and Development">Training and Development</option>
                      <option value="Employee Relations">Employee Relations</option>
                    </select>
                  </div>
                </div>

                <div class="form-actions">
                  <button type="submit" class="add-btn">Add Staff</button>
                  <button type="button" id="closeAddStaffPopup" class="cancel-btn">Close</button>
                </div>
              </form>

              
            </div>
          </div>

          <div class="popup-overlay" id="updateStaffPopup">
            <div class="popup-content">
              <h2>Update Staff</h2>
              <h3>Personal Information</h3>
              <form action="UpdateStaff.php" method="POST" enctype="multipart/form-data" class="staff-form">
                <input type="hidden" name="id">
                <input type="hidden" name="role" value="user">

                <div class="form-row">
                  <label>Username:</label>
                  <input type="text" name="username" placeholder="Username" required>

                  <label>First Name:</label>
                  <input type="text" name="firstname" placeholder="First Name" required>

                  <label>Middle Name:</label>
                  <input type="text" name="middlename" placeholder="Middle Name" required>
                </div>

                <div class="form-row">
                  <label>Last Name:</label>
                  <input type="text" name="lastname" placeholder="Last Name" required>

                  <label>Password:</label>
                  <input type="password" id="password" placeholder="Create Password"
                        title="Must contain at least 8 characters, including uppercase, lowercase, and a number"
                        pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" name="password">

                  <label>Email:</label>
                  <input type="email" name="email" placeholder="example@hotbox.com" required>
                </div>

                <div class="form-row">
                  <label>Birthdate:</label>
                  <input type="date" name="birthdate" required>

                  <label>Address:</label>
                  <input type="text" name="address" placeholder="Address" required>

                  <label>Contact No.:</label>
                  <input type="tel" name="contact" placeholder="09*********" pattern="[0-9]{11}" required>
                </div>

                <div class="form-row">
                  <label>Image:</label>
                  <input type="file" name="image" accept="image/*">

                  <label>Gender:</label>
                  <select name="gender" required>
                    <option value="" disabled selected>Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                  </select>

                  <div>
                    <!-- empty to balance row -->
                  </div> 
                </div>

                <h3>Department Information</h3>
                <div class="form-row">
                    <label>Department:</label>
                    <select name="dept_name" id="dept_name">
                      <option value="" selected>Select Department</option>
                      <option value="Medicine Department">Medicine Department</option>
                      <option value="Nursing Department">Nursing Department</option>
                      <option value="Laboratory Department">Laboratory Department</option>
                      <option value="Pharmacy Department">Pharmacy Department</option>
                      <option value="HR Department">HR Department</option>
                    </select>

                </div>

                <h3>Role-Level-Expertise</h3>
                <div class="form-row">
                  <label>Role:</label>
                  <select name="roles" id="rolesU" required>
                    <option value="" selected>Select Role</option>
                    <option value="Doctor">Doctor</option>
                    <option value="Nurse">Nurse</option>
                    <option value="LaboratoryStaff">Laboratory Staff</option>
                    <option value="Pharmacist">Pharmacist</option>
                    <option value="HR">HR Staff</option>
                  </select>

                  <!-- Doctor Level -->
                  <div id="DoctorLU">
                    <label>Level:</label>
                    <select name="level_doctor">
                      <option value="" selected>Select Level</option>
                      <option value="Junior Resident">Junior Resident</option>
                      <option value="Senior Resident">Senior Resident</option>
                      <option value="Specialist">Specialist</option>
                      <option value="Department Head">Department Head</option>
                    </select>
                  </div>

                  <!-- Doctor Expertise -->
                  <div id="DoctorU">
                    <label>Expertise:</label>
                    <select name="expertise_doctor">
                      <option value="" disabled selected>Select Expertise</option>
                      <option value="Cardiology">Cardiology</option>
                      <option value="Pediatrics">Pediatrics</option>
                      <option value="Surgery">Surgery</option>
                      <option value="Anesthesiology">Anesthesiology</option>
                      <option value="Internal Medicine">Internal Medicine</option>
                    </select>
                  </div>

                  <!-- Nurse Level -->
                  <div id="NurseLU">
                    <label>Level:</label>
                    <select name="level_nurse">
                      <option value="" selected>Select Level</option>
                      <option value="Junior Nurse">Junior Nurse</option>
                      <option value="Senior Nurse">Senior Nurse</option>
                      <option value="Head Nurse">Head Nurse</option>
                      <option value="Chief Nurse">Chief Nurse</option>
                    </select>
                  </div>

                  <!-- Nurse Expertise -->
                  <div id="NurseU">
                    <label>Expertise:</label>
                    <select name="expertise_nurse">
                      <option value="" disabled selected>Select Expertise</option>
                      <option value="ICU Nursing">ICU Nursing</option>
                      <option value="Pediatric Nursing">Pediatric Nursing</option>
                      <option value="Operating Room Nursing">Operating Room Nursing</option>
                      <option value="Emergency Nursing">Emergency Nursing</option>
                      <option value="Oncology Nursing">Oncology Nursing</option>
                    </select>
                  </div>

                  <!-- Laboratory Staff Level -->
                  <div id="LaboratoryStaffLU">
                    <label>Level:</label>
                    <select name="level_lab">
                      <option value="" selected>Select Level</option>
                      <option value="Laboratory Assistant">Laboratory Assistant</option>
                      <option value="Medical Technologist">Medical Technologist</option>
                      <option value="Senior Technologist">Senior Technologist</option>
                      <option value="Laboratory Supervisor">Laboratory Supervisor</option>
                    </select>
                  </div>

                  <!-- Laboratory Expertise -->
                  <div id="LaboratoryStaffU">
                    <label>Expertise:</label>
                    <select name="expertise_lab">
                      <option value="" disabled selected>Select Expertise</option>
                      <option value="Hematology">Hematology</option>
                      <option value="Microbiology">Microbiology</option>
                      <option value="Clinical Chemistry">Clinical Chemistry</option>
                      <option value="Histopathology">Histopathology</option>
                      <option value="Molecular Diagnostics">Molecular Diagnostics</option>
                    </select>
                  </div>

                  <!-- Pharmacist Level -->
                  <div id="PharmacistLU">
                    <label>Level:</label>
                    <select name="level_pharmacist">
                      <option value="" selected>Select Level</option>
                      <option value="Junior Pharmacist">Junior Pharmacist</option>
                      <option value="Senior Pharmacist">Senior Pharmacist</option>
                      <option value="Chief Pharmacist">Chief Pharmacist</option>
                      <option value="Pharmacy Head">Pharmacy Head</option>
                    </select>
                  </div>

                  <!-- Pharmacist Expertise -->
                  <div id="PharmacistU">
                    <label>Expertise:</label>
                    <select name="expertise_pharmacist">
                      <option value="" selected>Select Expertise</option>
                      <option value="Clinical">Clinical</option>
                      <option value="Industrial">Industrial</option>
                      <option value="Dispensing">Dispensing</option>
                    </select>
                  </div>

                  <!-- ✅ HR Staff Level -->
                  <div id="HRLU">
                    <label>Level:</label>
                    <select name="level_hr">
                      <option value="" disabled selected>Select Level</option>
                      <option value="HR Assistant">HR Assistant</option>
                      <option value="HR Officer">HR Officer</option>
                      <option value="HR Supervisor">HR Supervisor</option>
                      <option value="HR Manager">HR Manager</option>
                    </select>
                  </div>

                  <!-- ✅ HR Staff Expertise -->
                  <div id="HRU">
                    <label>Expertise:</label>
                    <select name="expertise_hr">
                      <option value="" disabled selected>Select Expertise</option>
                      <option value="Recruitment">Recruitment</option>
                      <option value="Payroll">Payroll</option>
                      <option value="Training and Development">Training and Development</option>
                      <option value="Employee Relations">Employee Relations</option>
                    </select>
                  </div>
                </div>

                <div class="form-actions">
                  <button type="submit" class="add-btn">Update Staff</button>
                  <button type="button" id="closeUpdateStaffPopup" class="cancel-btn">Close</button>
                </div>
              </form>


            </div>
          </div>

          <!-- Staff Table -->
          <div class="staff-table">
            <table>
              <thead>
                <tr>
                  <th>Image</th>
                  <th>Department</th>
                  <th>Username</th>
                  <th>Full Name</th>
                  <th>Email</th>
                  <th>Birthdate</th>
                  <th>Address</th>
                  <th>Contact Number</th>
                  <th>Gender</th>
                  <th>Role</th>
                  <th>Level</th>
                  <th>Expertise</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody id="staffTableBody">
                <?php
include("../connection.php");

// ✅ Proper JOIN including department name
$sql = "SELECT 
          s.*, 
          d.dept_name, 
          d.role, 
          d.level, 
          d.expertise 
        FROM staff s
        LEFT JOIN department d ON s.staff_id = d.staff_id
        ORDER BY d.role ASC";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    // Safely get each field
    $username   = htmlspecialchars($row['username'] ?? '');
    $firstname  = htmlspecialchars($row['firstname'] ?? '');
    $middlename = htmlspecialchars($row['middlename'] ?? '');
    $lastname   = htmlspecialchars($row['lastname'] ?? '');
    $email      = htmlspecialchars($row['email'] ?? '');
    $birthdate  = htmlspecialchars($row['birthdate'] ?? '');
    $address    = htmlspecialchars($row['address'] ?? '');
    $contact    = htmlspecialchars($row['contact_number'] ?? '');
    $gender     = htmlspecialchars($row['gender'] ?? '');
    $dept_name  = htmlspecialchars($row['dept_name'] ?? '—');
    $role       = htmlspecialchars($row['role'] ?? '');
    $level      = htmlspecialchars($row['level'] ?? '');
    $expertise  = htmlspecialchars($row['expertise'] ?? '');

    // Full name
    $fullName = trim("$firstname $middlename $lastname");

    // Default image path
    $defaultImg = "images/def.jpg";
    $imgPath = !empty($row['img']) ? "../" . $row['img'] : $defaultImg;

    echo "
    <tr>
      <td><img src='{$imgPath}' width='50' height='50' style='border-radius:50%; object-fit:cover;'></td>
      <td>{$dept_name}</td>
      <td>{$username}</td>
      <td>{$fullName}</td>
      <td>{$email}</td>
      <td>{$birthdate}</td>
      <td>{$address}</td>
      <td>{$contact}</td>
      <td>{$gender}</td>
      <td>{$role}</td>
      <td>{$level}</td>
      <td>{$expertise}</td>
      <td>
        <div class='item-buttons'>
          <button class='UpdateStaff'
            data-id='{$row['staff_id']}'
            data-username='{$row['username']}'
            data-firstname='{$row['firstname']}'
            data-middlename='{$row['middlename']}'
            data-lastname='{$row['lastname']}'
            data-email='{$row['email']}'
            data-birthdate='{$row['birthdate']}'
            data-address='{$row['address']}'
            data-contact='{$row['contact_number']}'
            data-gender='{$row['gender']}'
            data-dept='{$row['dept_name']}'
            data-role='{$row['role']}'
            data-level='{$row['level']}'
            data-expertise='{$row['expertise']}'
          >✏️ Edit</button>
        </div>

        <form action='DeleteStaff.php' method='POST' style='display:inline;'>
          <input type='hidden' name='id' value='" . htmlspecialchars($row['staff_id']) . "'>
          <div class='item-buttons'>
            <button type='submit' onclick='return confirm(\"Are you sure you want to delete this staff?\")'>🗑️ Delete</button>
          </div>
        </form>
      </td>
    </tr>";
  }
} else {
  echo "<tr><td colspan='13'>No staff found.</td></tr>";
}

$conn->close();
?>

              </tbody>
            </table>
          </div>



        </div>
      </section>

      <section id="lesson" class="section hidden">
  <h1>Lesson Section</h1>
  <div class="content">
    
    <!-- Add Lesson Button + Search -->
    <div class="add-button">
      <button class="AddLessonButton">
        <i class="fas fa-plus"></i>
        <span>Add Lesson</span>
      </button>

      <div class="search-container">
        <input type="text" id="searchLesson" placeholder="Search lessons...">
      </div>
    </div>

    <!-- Popup Form for Adding Lessons -->
    <div class="popup-overlay" id="addLessonPopup">
      <div class="popup-content">
        <h2>Add New Lesson</h2>
        <form action="AddLesson.php" method="post">
          <div class="form-row">
            <label>Lesson Category:</label>
            <select name="category" id="category" required>
              <option value="" selected>Select Category</option>
              <option value="Orientation">Orientation & Onboarding</option>
              <option value="Mandatory Compliance">Mandatory Compliance</option>
              <option value="Clinical Skills Development">Clinical Skills Development</option>
              <option value="Patient Safety">Patient Safety</option>
              <option value="Technology Health Training">Technology Health Training</option>
            </select>

            <label>Lesson Link:</label>
            <input type="url" name="url" placeholder="https://example.com" required>
          </div>

          <div class="form-actions">
            <button type="submit" class="add-btn">Add Lesson</button>
            <button type="button" id="closeAddLessonPopup" class="cancel-btn">Close</button>
          </div>
        </form>
      </div>
    </div>

    <div class="popup-overlay" id="updateLessonPopup">
      <div class="popup-content">
        <h2>Update Lesson</h2>
        <form action="UpdateLesson.php" method="post">
          <input type="hidden" name="id">
          <div class="form-row">
            <label>Lesson Category:</label>
            <select name="category" id="category">
              <option value="" selected>Select Category</option>
              <option value="Orientation">Orientation & Onboarding</option>
              <option value="Mandatory Compliance">Mandatory Compliance</option>
              <option value="Clinical Skills Development">Clinical Skills Development</option>
              <option value="Patient Safety">Patient Safety</option>
              <option value="Technology Health Training">Technology Health Training</option>
            </select>

            <label>Lesson Link:</label>
            <input type="url" name="url" placeholder="https://example.com">
          </div>

          <div class="form-actions">
            <button type="submit" class="add-btn">Add Lesson</button>
            <button type="button" id="closeAddLessonPopup" class="cancel-btn">Close</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Lessons Table -->
    <div class="lesson-table">
      <table>
        <thead>
          <tr>
            <th>Lesson Category</th>
            <th>Lesson Link</th>
            <th>Date Created</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          include("../connection.php");
          $sql = "SELECT * FROM lessons ORDER BY created_at DESC";
          $result = $conn->query($sql);

          if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                  $id        = htmlspecialchars($row['id']);
                  $category  = htmlspecialchars($row['category']);
                  $url       = htmlspecialchars($row['url']);
                  $date      = htmlspecialchars($row['created_at']);

                  echo "
                  <tr>
                    <td>{$category}</td>
                    <td><a href='{$url}' target='_blank'>{$url}</a></td>
                    <td>{$date}</td>
                    <td>
                      <div class='item-buttons'>
                        <button class='UpdateLesson' 
                          data-id='{$id}' 
                          data-category='{$category}' 
                          data-url='{$url}'>✏️ Edit</button>

                        <form action='DeleteLesson.php' method='POST' style='display:inline;'>
                          <input type='hidden' name='id' value='{$id}'>
                          <button type='submit' onclick='return confirm(\"Are you sure you want to delete this lesson?\")'>🗑️ Delete</button>
                        </form>
                      </div>
                    </td>
                  </tr>";
              }
          } else {
              echo "<tr><td colspan='4'>No lessons found.</td></tr>";
          }

          $conn->close();
          ?>
        </tbody>
      </table>
    </div>

  </div>
</section>

      <section id="training" class="section hidden">
          <h1>Training Section</h1>
          <div class="content">
            <div class="add-button">
                <button class="AddTrainingButton">
                    <i class="fas fa-plus"></i>
                    <span>Add Training</span>
                </button>

                <div class="search-container">
                    <input type="text" id="searchTraining" placeholder="Search Training...">
                </div>
            </div>
            <div class="popup-overlay" id="addTrainingPopup">
                <div class="popup-content">
                    <h2>Add New Training</h2>
                    <form action="AddTraining.php" method="post">
                        <div class="form-row">
                            <label>Training Category:</label>
                            <select name="category" id="category" required>
                                <option value="" selected>Select Category</option>
                                <option value="Workshop Seminar">Workshop Seminar</option>
                                <option value="Clinical Practice">Clinical Practice</option>
                                <option value="Patient Safety">Patient Safety</option>
                                <option value="Infection Control">Infection Control</option>
                                <option value="Data Privacy">Data Privacy</option>
                            </select>

                            <label>Training Link</label>
                            <input type="url" name="url" placeholder="https://example.com" required>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="add-btn">Add Lesson</button>
                            <button type="button" id="closeAddTrainingPopup" class="cancel-btn">Close</button>
                        </div>
                    </form>

                </div>
            </div>

            <div class="popup-overlay" id="updateTrainingPopup">
                <div class="popup-content">
                    <h2>Update Training</h2>
                    <form action="UpdateTraining.php" method="post">
                        <div class="form-row">
                            <label>Training Category:</label>
                            <select name="category" id="category">
                                <option value="" selected>Select Category</option>
                                <option value="Workshop Seminar">Workshop Seminar</option>
                                <option value="Clinical Practice">Clinical Practice</option>
                                <option value="Patient Safety">Patient Safety</option>
                                <option value="Infection Control">Infection Control</option>
                                <option value="Data Privacy">Data Privacy</option>
                            </select>

                            <label>Training Link</label>
                            <input type="url" name="url" placeholder="https://example.com">
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="add-btn">Add Lesson</button>
                            <button type="button" id="closeAddTrainingPopup" class="cancel-btn">Close</button>
                        </div>
                    </form>

                </div>
            </div>

            <div class="training-table">
                <table>
                    <thead>
                        <tr>
                            <th>Training Category</th>
                            <th>Lesson Link</th>
                            <th>Date Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
          include("../connection.php");
          $sql = "SELECT * FROM training ORDER BY created_at DESC";
          $result = $conn->query($sql);

          if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                  $id        = htmlspecialchars($row['id']);
                  $category  = htmlspecialchars($row['category']);
                  $url       = htmlspecialchars($row['url']);
                  $date      = htmlspecialchars($row['created_at']);

                  echo "
                  <tr>
                    <td>{$category}</td>
                    <td><a href='{$url}' target='_blank'>{$url}</a></td>
                    <td>{$date}</td>
                    <td>
                      <div class='item-buttons'>
                        <button class='UpdateTraining' 
                          data-id='{$id}' 
                          data-category='{$category}' 
                          data-url='{$url}'>✏️ Edit</button>

                        <form action='DeleteLesson.php' method='POST' style='display:inline;'>
                          <input type='hidden' name='id' value='{$id}'>
                          <button type='submit' onclick='return confirm(\"Are you sure you want to delete this lesson?\")'>🗑️ Delete</button>
                        </form>
                      </div>
                    </td>
                  </tr>";
              }
          } else {
              echo "<tr><td colspan='4'>No lessons found.</td></tr>";
          }

          $conn->close();
          ?>
                    </tbody>
                </table>

            </div>

          </div>
      </section>

      <section id="succession" class="section hidden">
  <h1>Succession Section</h1>
  <div class="content">

    <!-- 🔹 Update Popup -->
    <div class="popup-overlay" id="updateSuccessPopup">
      <div class="popup-content">
        <h2>Performance VS Potential Grid</h2>
        <form action="UpdateSuccess.php" method="post">
          <input type="hidden" name="staff_id">

          <div class="form-row">
            <label>Department:</label>
            <input type="text" name="department" readonly>

            <label>Full Name:</label>
            <input type="text" name="firstname" readonly>
        </div>

          <div class="form-row">
            <label>Performance:</label>
            <select name="performance" required>
              <option value="">Select Performance</option>
              <option value="Poor Performance">Poor Performance</option>
              <option value="Good Performance">Good Performance</option>
              <option value="Outstanding Performance">Outstanding Performance</option>
            </select>

            <label>Potential:</label>
            <select name="potential" required>
              <option value="">Select Potential</option>
              <option value="Poor Potential">Poor Potential</option>
              <option value="Good Potential">Good Potential</option>
              <option value="Outstanding Potential">Outstanding Potential</option>
            </select>
          </div>

          <div class="form-actions">
            <button type="submit" class="add-btn">💾 Save</button>
            <button type="button" id="closeAddUpdatePopup" class="cancel-btn">❌ Close</button>
          </div>
        </form>
      </div>
    </div>

    <!-- 🔹 Grid Image -->
    <div class="lesson-image-container">
      <img src="../images/grid.jpg" alt="Performance Grid">
    </div>

    <div class="lesson-info">
      <h2>Staff Performance vs Potential</h2>

      <div class="staff-table">
        <table>
          <thead>
            <tr>
              <th>Department</th>
              <th>Full Name</th>
              <th>Email</th>
              <th>Role</th>
              <th>Level</th>
              <th>Expertise</th>
              <th>Potential</th>
              <th>Performance</th>
              <th>Overall Evaluation</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
include("../connection.php");

$sql = "
  SELECT 
    s.success_id,
    st.staff_id,
    CONCAT(st.firstname, ' ', st.middlename, ' ', st.lastname) AS fullname,
    st.email,
    d.dept_name,
    d.role,
    d.level,
    d.expertise,
    s.potential,
    s.performance
  FROM staff st
  LEFT JOIN department d ON st.staff_id = d.staff_id
  LEFT JOIN success s ON st.staff_id = s.staff_id
  ORDER BY st.staff_id ASC
";

$result = $conn->query($sql);

function getOverallEvaluation($performance, $potential) {
    $performance = strtolower($performance);
    $potential = strtolower($potential);

    $grid = [
        'poor potential' => [
            'poor performance' => '3C',
            'good performance' => '3B',
            'outstanding performance' => '3A'
        ],
        'good potential' => [
            'poor performance' => '2C',
            'good performance' => '2B',
            'outstanding performance' => '2A'
        ],
        'outstanding potential' => [
            'poor performance' => '1C',
            'good performance' => '1B',
            'outstanding performance' => '1A'
        ]
    ];

    return $grid[$potential][$performance] ?? 'N/A';
}

if (!$result) {
    echo "<tr><td colspan='9' style='color:red;'>SQL Error: " . $conn->error . "</td></tr>";
} elseif ($result->num_rows === 0) {
    echo "<tr><td colspan='9'>No staff data found.</td></tr>";
} else {
    while ($row = $result->fetch_assoc()) {
        $success_id = htmlspecialchars($row['success_id'] ?? '');
        $dept_name = htmlspecialchars($row['dept_name'] ?? 'N/A');
        $fullname = htmlspecialchars($row['fullname'] ?? 'N/A');
        $email = htmlspecialchars($row['email'] ?? 'N/A');
        $role = htmlspecialchars($row['role'] ?? 'N/A');
        $level = htmlspecialchars($row['level'] ?? 'N/A');
        $expertise = htmlspecialchars($row['expertise'] ?? 'N/A');
        $potential = htmlspecialchars($row['potential'] ?? '');
        $performance = htmlspecialchars($row['performance'] ?? '');
        $overall_evaluation = getOverallEvaluation($performance, $potential);


        echo "
        <tr>
          <td>{$dept_name}</td>
          <td>{$fullname}</td>
          <td>{$email}</td>
          <td>{$role}</td>
          <td>{$level}</td>
          <td>{$expertise}</td>
          <td>{$potential}</td>
          <td>{$performance}</td>
          <td>{$overall_evaluation}</td>

          <td>
            <div class='item-buttons'>
              <button class='UpdateSuccess'
  data-id='{$row['staff_id']}'
  data-dept='{$dept_name}'
  data-firstname='{$row['fullname']}'
  data-potential='{$potential}'
  data-performance='{$performance}'
>✏️ Edit</button>



              <form action='DeleteSuccess.php' method='POST' style='display:inline;'>
                <input type='hidden' name='success_id' value='{$success_id}'>
                <button type='submit' onclick='return confirm(\"Are you sure you want to delete this record?\")'>
                  🗑️ Delete
                </button>
              </form>
            </div>
          </td>
        </tr>
        ";
    }
}

$conn->close();
?>


          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

      <section id="reports" class="section hidden">
          <h1>Reports Section</h1>
      </section>
    </main>
</div>

<script src="showsection.js"></script>
<script src="select.js"></script>
<script src="staffpopup.js"></script>
<script src="lessonpopup.js"></script>
<script src="trainingpopup.js"></script>
<script src="successpopup.js"></script>
</body>
</html>