function showSection(sectionId, event) {
    // Hide all sections
    const sections = document.querySelectorAll('.section');
    sections.forEach(section => {
        section.classList.remove('active');
        section.classList.add('hidden');
    });

    // Remove active class from all tabs
    const tabs = document.querySelectorAll('.sidebar-button');
    tabs.forEach(tab => tab.classList.remove('active'));

    // Show selected section
    const section = document.getElementById(sectionId);
    if (section) {
        section.classList.add('active');
        section.classList.remove('hidden');
    }

    // Add active class to clicked tab (only if clicked)
    if (event) {
        event.target.classList.add('active');
    } else {
        // Find and highlight the matching sidebar button if loaded from storage
        const savedTab = document.querySelector(`[onclick*="${sectionId}"]`);
        if (savedTab) savedTab.classList.add('active');
    }

    // Save the current section to localStorage
    localStorage.setItem('activeSection', sectionId);

    // Load section-specific data
    switch (sectionId) {
        case 'dashboard': load(); break;
        case 'staff': loadLearningPaths(); break;
        case 'succession': loadSuccessionPlans(); break;
        case 'ess': loadESS(); break;
        case 'competencies': loadCompetencies(); break;
        case 'training': loadTraining(); break;
        case 'compliance': loadCompliance(); break;
        case 'reports': loadReports(); break;
    }
}

// Restore last active section and highlight
window.addEventListener('DOMContentLoaded', () => {
    const savedSection = localStorage.getItem('activeSection');
    if (savedSection) {
        showSection(savedSection); // no event, triggers highlight logic
    } else {
        showSection('dashboard');
    }
});
