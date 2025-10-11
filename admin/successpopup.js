document.addEventListener('DOMContentLoaded', function () {
  // --- ELEMENTS ---
  const addSuccessPopup = document.getElementById('addSuccessPopup');
  const closeAddSuccessPopup = document.getElementById('closeAddSuccessPopup');
  const addSuccessButtons = document.querySelectorAll('.AddSuccessButton'); // ✅ use ALL buttons

  const updateSuccessPopup = document.getElementById('updateSuccessPopup');
  const closeUpdateSuccessPopup = document.getElementById('closeUpdateSuccessPopup');
  const updateButtons = document.querySelectorAll('.UpdateSuccess');

  // --- ADD SUCCESS POPUP ---
  addSuccessButtons.forEach(button => {
    button.addEventListener('click', () => {
      if (addSuccessPopup) {
        addSuccessPopup.style.display = 'flex';

        // ✅ Prefill data from button attributes
        const dept = button.dataset.dept || '';
        const firstname = button.dataset.firstname || '';
        const middlename = button.dataset.middlename || '';
        const lastname = button.dataset.lastname || '';
        const id = button.dataset.id || '';

        const form = addSuccessPopup.querySelector('form');
        if (form) {
          form.querySelector('input[name="department"]').value = dept;
          form.querySelector('input[name="firstname"]').value = firstname;
          form.querySelector('input[name="middlename"]').value = middlename;
          form.querySelector('input[name="lastname"]').value = lastname;
          form.querySelector('input[name="staff_id"]').value = id; // hidden field
        }
      }
    });
  });

  if (closeAddSuccessPopup) {
    closeAddSuccessPopup.addEventListener('click', () => {
      addSuccessPopup.style.display = 'none';
    });
  }

  // --- UPDATE SUCCESS POPUP ---
  updateButtons.forEach(button => {
    button.addEventListener('click', () => {
      if (updateSuccessPopup) {
        updateSuccessPopup.style.display = 'flex';

        const id = button.dataset.id || '';
        const dept = button.dataset.dept || '';
        const firstname = button.dataset.firstname || '';
        const middlename = button.dataset.middlename || '';
        const lastname = button.dataset.lastname || '';
        const potential = button.dataset.potential || '';
        const performance = button.dataset.performance || '';

        const form = updateSuccessPopup.querySelector('form');
        if (form) {
          form.querySelector('input[name="staff_id"]').value = id;
          form.querySelector('input[name="department"]').value = dept;
          form.querySelector('input[name="firstname"]').value = firstname;
          form.querySelector('input[name="middlename"]').value = middlename;
          form.querySelector('input[name="lastname"]').value = lastname;
          form.querySelector('select[name="potential"]').value = potential;
          form.querySelector('select[name="performance"]').value = performance;
        }
      }
    });
  });

  if (closeUpdateSuccessPopup) {
    closeUpdateSuccessPopup.addEventListener('click', () => {
      updateSuccessPopup.style.display = 'none';
    });
  }

  // --- CLOSE POPUPS WHEN CLICKING OUTSIDE ---
  window.addEventListener('click', (e) => {
    if (e.target === addSuccessPopup) addSuccessPopup.style.display = 'none';
    if (e.target === updateSuccessPopup) updateSuccessPopup.style.display = 'none';
  });
});
