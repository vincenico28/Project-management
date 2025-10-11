<?php
// Redirect if already logged in
if (isset($_SESSION['username'])) {
    if ($_SESSION['role'] === 'admin' || $_SESSION['username'] === 'admin') {
        header("Location: index.php");
    } else {
        header("Location: login.php");
    }
    exit();
}
?>
    
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Hospital  Management System</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="container">
            <div class="header">
                <aside>
                    <div class="dropdown">
                        <!--<button class="nav-tab" onclick="window.location.href='../../logout.php';"><img src="images/def.jpg" alt="profile" width="30" height="30"><h3 style="color: #333; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif" >Logout</h3></button>-->
                        <button onclick="myFunction()" class="dropbtn"><img class="profile-dropdown" src="images/def.jpg" alt="profile" width="50" height="50"><h3 style="color: #333; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif" ></button>
                            <div id="myDropdown" class="dropdown-content">
                                <a href="profile.php">Profile</a>
                                <a href="logout.php">Logout</a>
                            </div>
                    </div>
                </aside>
                <h1>Hospital  Management System</h1>
                <div class="nav-tabs">
                    <button class="nav-tab active" onclick="showSection('dashboard')">Dashboard</button>
                    <button class="nav-tab" onclick="showSection('learning')">Learning Modules</button>
                    <button class="nav-tab" onclick="showSection('ess')">Employee Self-Service</button>
                    <button class="nav-tab" onclick="showSection('training')">Training</button>
                    <button class="nav-tab" onclick="showSection('reports')">Reports</button>
                </div>
            </div>

            <!-- Dashboard Section -->
            <div id="dashboard" class="content-section active">
                <h2 class="section-title">Announcements</h2>
                <div class="dashboard-grid">
                    <img src="images/announcement2.jpg" alt="">
                </div>
                <div class="dashboard-charts">
                    <img src="images/announcement.jpg" alt="">
                </div>
            </div>

            <!-- Learning Management Section -->
            <div id="learning" class="content-section">
                <h2 class="section-title">Learning Module</h2>
                <img src="images/mvv.jpg" alt="">

                <!-- PLACE LESSON PHP HERE -->


            </div>

            <!-- Employee Self-Service Section -->
            <div id="ess" class="content-section">
                <h2 class="section-title">Employee Self-Service</h2>
                <div class="action-bar">
                    <input type="text" id="essSearch" placeholder="Search training or competencies..." oninput="searchESS()">
                    <select id="essFilter" onchange="filterESS()">
                        <option value="">All Items</option>
                        <option value="Training">Training</option>
                        <option value="Competencies">Competencies</option>
                        <option value="Certifications">Certifications</option>
                    </select>
                </div>
                <div id="essList" class="training-list"></div>
            </div>

            <!-- Training Management Section -->
            <div id="training" class="content-section">
                <h2 class="section-title">Training Management</h2>
                <div class="action-bar">
                    <button class="btn-primary" onclick="showScheduleTrainingModal()">Schedule Training</button>
                    <select id="trainingStatus" onchange="filterTraining()">
                        <option value="">All Status</option>
                        <option value="Scheduled">Scheduled</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
                <div id="trainingList" class="training-list"></div>
            </div>

            <!-- Reports & Analytics Section -->
            <div id="reports" class="content-section">
                <h2 class="section-title">Reports & Analytics</h2>
                <div class="report-filters">
                    <select id="reportType">
                        <option value="department">Department Report</option>
                        <option value="competency">Competency Report</option>
                        <option value="training">Training Report</option>
                        <option value="compliance">Compliance Report</option>
                    </select>
                    <input type="date" id="reportStartDate">
                    <input type="date" id="reportEndDate">
                    <button class="btn-primary" onclick="generateReport()">Generate Report</button>
                    <button class="btn-secondary" onclick="exportReport()">Export PDF</button>
                </div>
                <div class="report-content" id="reportContent">
                    <div class="report-placeholder">
                        Select report parameters and click "Generate Report" to view analytics
                    </div>
                </div>
            </div>
        </div>
        <script src="script.js"></script>
    </body>
    </html>