// --- POPUP ELEMENTS ---
const addStaffPopup = document.getElementById('addStaffPopup');
const addStaffButtons = document.querySelectorAll('.AddStaffButton');
const closeAddStaffPopupBtn = document.getElementById('closeAddStaffPopup');

const updateStaffPopup = document.getElementById('updateStaffPopup');
const updateStaffButtons = document.querySelectorAll('.UpdateStaff');
const closeUpdateStaffPopupBtn = document.getElementById('closeUpdateStaffPopup');

// --- ADD STAFF POPUP ---
addStaffButtons.forEach(btn => {
  btn.addEventListener('click', () => {
    addStaffPopup.style.display = 'flex';
  });
});

closeAddStaffPopupBtn.addEventListener('click', () => {
  addStaffPopup.style.display = 'none';
});

// --- UPDATE STAFF POPUP ---
updateStaffButtons.forEach(btn => {
  btn.addEventListener('click', () => {
    updateStaffPopup.style.display = 'flex';

    // Target the form inside popup
    const form = updateStaffPopup.querySelector('form');

    // Fill text and input fields
    form.querySelector('input[name="id"]').value = btn.dataset.id;
    form.querySelector('input[name="username"]').value = btn.dataset.username;
    form.querySelector('input[name="firstname"]').value = btn.dataset.firstname;
    form.querySelector('input[name="middlename"]').value = btn.dataset.middlename;
    form.querySelector('input[name="lastname"]').value = btn.dataset.lastname;
    form.querySelector('input[name="email"]').value = btn.dataset.email;
    form.querySelector('input[name="birthdate"]').value = btn.dataset.birthdate;
    form.querySelector('input[name="address"]').value = btn.dataset.address;
    form.querySelector('input[name="contact"]').value = btn.dataset.contact;
    form.querySelector('select[name="gender"]').value = btn.dataset.gender;

    // Role-Level-Expertise
    form.querySelector('select[name="roles"]').value = btn.dataset.role;
    showRoleFields(btn.dataset.role); // ✅ call function to show proper fields
  });
});

// --- CLOSE UPDATE STAFF POPUP ---
closeUpdateStaffPopupBtn.addEventListener('click', () => {
  updateStaffPopup.style.display = 'none';
});

// --- Helper: Show role-specific fields ---
function showRoleFields(role) {
  const allRoleSections = [
    "DoctorL", "Doctor",
    "NurseL", "Nurse",
    "LaboratoryStaffL", "LaboratoryStaff",
    "PharmacistL", "Pharmacist",
    "HRL", "HR"
  ];
  allRoleSections.forEach(id => {
    document.getElementById(id).style.display = "none";
  });

  if (document.getElementById(role + "L")) {
    document.getElementById(role + "L").style.display = "block";
  }
  if (document.getElementById(role)) {
    document.getElementById(role).style.display = "block";
  }
}


