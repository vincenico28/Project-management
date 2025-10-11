
/* When the user clicks on the button,
toggle between hiding and showing the dropdown content */
function myFunction() {
  document.getElementById("myDropdown").classList.toggle("show");
}

// Close the dropdown menu if the user clicks outside of it
window.onclick = function(event) {
  if (!event.target.matches('.dropbtn')) {
    var dropdowns = document.getElementsByClassName("dropdown-content");
    var i;
    for (i = 0; i < dropdowns.length; i++) {
      var openDropdown = dropdowns[i];
      if (openDropdown.classList.contains('show')) {
        openDropdown.classList.remove('show');
      }
    }
  }
}

// Sample Data Storage
let employees = [
    {
        id: 'EMP001',
        name: 'Dr. Sarah Johnson',
        department: 'Emergency',
        role: 'Emergency Physician',
        email: 'sarah.johnson@hospital.com',
        competencyScore: 92,
        lastTraining: '2024-06-15',
        status: 'active'
    },
    {
        id: 'EMP002',
        name: 'Nurse Maria Garcia',
        department: 'ICU',
        role: 'ICU Nurse',
        email: 'maria.garcia@hospital.com',
        competencyScore: 88,
        lastTraining: '2024-06-20',
        status: 'active'
    },
    {
        id: 'EMP003',
        name: 'Dr. Michael Chen',
        department: 'Surgery',
        role: 'Cardiac Surgeon',
        email: 'michael.chen@hospital.com',
        competencyScore: 95,
        lastTraining: '2024-06-10',
        status: 'active'
    },
    {
        id: 'EMP004',
        name: 'Lisa Thompson',
        department: 'Nursing',
        role: 'Charge Nurse',
        email: 'lisa.thompson@hospital.com',
        competencyScore: 85,
        lastTraining: '2024-06-25',
        status: 'active'
    },
    {
        id: 'EMP005',
        name: 'Dr. Robert Kim',
        department: 'Cardiology',
        role: 'Cardiologist',
        email: 'robert.kim@hospital.com',
        competencyScore: 90,
        lastTraining: '2024-06-12',
        status: 'active'
    }
];

let competencies = [
    {
        id: 'COMP001',
        name: 'Basic Life Support (BLS)',
        category: 'Clinical',
        description: 'Essential life-saving techniques for cardiac emergencies',
        validityPeriod: 24,
        status: 'active'
    },
    {
        id: 'COMP002',
        name: 'Advanced Cardiac Life Support (ACLS)',
        category: 'Clinical',
        description: 'Advanced interventions for cardiac arrest and other emergencies',
        validityPeriod: 24,
        status: 'active'
    },
    {
        id: 'COMP003',
        name: 'Infection Control',
        category: 'Safety',
        description: 'Protocols for preventing healthcare-associated infections',
        validityPeriod: 12,
        status: 'active'
    },
    {
        id: 'COMP004',
        name: 'Patient Communication',
        category: 'Communication',
        description: 'Effective communication strategies with patients and families',
        validityPeriod: 36,
        status: 'active'
    },
    {
        id: 'COMP005',
        name: 'Medical Device Operation',
        category: 'Technical',
        description: 'Proper use and maintenance of medical equipment',
        validityPeriod: 12,
        status: 'active'
    }
];

let trainingSessions = [
    {
        id: 'TRN001',
        title: 'BLS Certification Renewal',
        competency: 'Basic Life Support (BLS)',
        instructor: 'Dr. Emily Wilson',
        date: '2024-07-15',
        duration: '4 hours',
        status: 'Scheduled',
        participants: 15
    },
    {
        id: 'TRN002',
        title: 'Infection Control Update',
        competency: 'Infection Control',
        instructor: 'Sarah Mitchell, RN',
        date: '2024-07-20',
        duration: '2 hours',
        status: 'Scheduled',
        participants: 25
    },
    {
        id: 'TRN003',
        title: 'New Equipment Training',
        competency: 'Medical Device Operation',
        instructor: 'Tech Team',
        date: '2024-07-12',
        duration: '3 hours',
        status: 'Completed',
        participants: 20
    }
];

let complianceData = [
    {
        employeeId: 'EMP001',
        employeeName: 'Dr. Sarah Johnson',
        competency: 'Basic Life Support (BLS)',
        status: 'Current',
        dueDate: '2024-08-15',
        completedDate: '2024-06-15'
    },
    {
        employeeId: 'EMP002',
        employeeName: 'Nurse Maria Garcia',
        competency: 'Infection Control',
        status: 'Expiring Soon',
        dueDate: '2024-07-20',
        completedDate: '2024-06-20'
    },
    {
        employeeId: 'EMP003',
        employeeName: 'Dr. Michael Chen',
        competency: 'ACLS',
        status: 'Overdue',
        dueDate: '2024-07-01',
        completedDate: '2024-05-01'
    }
];

let learningPaths = [
    {
        id: 'LP001',
        title: 'Clinical Excellence Path',
        category: 'Clinical',
        description: 'Comprehensive training for clinical staff',
        duration: '6 months',
        status: 'Active',
        assignedEmployees: 10
    },
    {
        id: 'LP002',
        title: 'Safety Compliance Path',
        category: 'Safety',
        description: 'Mandatory safety training program',
        duration: '3 months',
        status: 'Active',
        assignedEmployees: 15
    }
];

let successionPlans = [
    {
        id: 'SP001',
        role: 'Emergency Physician',
        candidate: 'Dr. Sarah Johnson',
        readiness: 'High',
        developmentPlan: 'Leadership training, advanced certifications',
        targetDate: '2025-06-01'
    },
    {
        id: 'SP002',
        role: 'Charge Nurse',
        candidate: 'Lisa Thompson',
        readiness: 'Medium',
        developmentPlan: 'Management skills course',
        targetDate: '2025-09-01'
    }
];

let essItems = [
    {
        id: 'ESS001',
        type: 'Training',
        title: 'BLS Certification Renewal',
        status: 'Enrolled',
        dueDate: '2024-07-15',
        employeeId: 'EMP001'
    },
    {
        id: 'ESS002',
        type: 'Competency',
        title: 'Infection Control',
        status: 'Pending',
        dueDate: '2024-07-20',
        employeeId: 'EMP002'
    }
];

// Navigation Functions
function showSection(sectionId) {
    // Hide all sections
    const sections = document.querySelectorAll('.content-section');
    sections.forEach(section => section.classList.remove('active'));
    
    // Remove active class from all tabs
    const tabs = document.querySelectorAll('.nav-tab');
    tabs.forEach(tab => tab.classList.remove('active'));
    
    // Show selected section
    document.getElementById(sectionId).classList.add('active');
    
    // Add active class to clicked tab
    event.target.classList.add('active');
    
    // Load section-specific data
    switch(sectionId) {
        case 'dashboard':
            loadDashboard();
            break;
        case 'learning':
            loadLearningPaths();
            break;
        case 'succession':
            loadSuccessionPlans();
            break;
        case 'ess':
            loadESS();
            break;
        case 'competencies':
            loadCompetencies();
            break;
        case 'training':
            loadTraining();
            break;
        case 'compliance':
            loadCompliance();
            break;
        case 'reports':
            loadReports();
            break;
    }
}


