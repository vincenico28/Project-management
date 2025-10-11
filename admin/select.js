document.addEventListener('DOMContentLoaded', function () {
  const roleSelect = document.getElementById('roles');
  const roleSections = ['Doctor', 'Nurse', 'LaboratoryStaff', 'Pharmacist', 'HR'];

  function hideAll() {
    roleSections.forEach(role => {
      const levelDiv = document.getElementById(role + 'L');
      const expDiv = document.getElementById(role);

      if (levelDiv) levelDiv.style.display = 'none';
      if (expDiv) expDiv.style.display = 'none';

      const levelSelect = levelDiv?.querySelector('select');
      const expSelect = expDiv?.querySelector('select');
      if (levelSelect) levelSelect.required = false;
      if (expSelect) expSelect.required = false;
    });
  }

  function setupLevelListener(levelSelect, expDiv) {
    // Remove previous listeners by cloning
    const newSelect = levelSelect.cloneNode(true);
    levelSelect.parentNode.replaceChild(newSelect, levelSelect);

    newSelect.addEventListener('change', function () {
      const selectedIndex = this.selectedIndex; // 0-based index
      const expSelect = expDiv?.querySelector('select');
      if (expDiv) {
        if (selectedIndex === 3 || selectedIndex === 4) {
          expDiv.style.display = 'block';
          if (expSelect) expSelect.required = true;
        } else {
          expDiv.style.display = 'none';
          if (expSelect) expSelect.required = false;
        }
      }
    });
  }

  roleSelect.addEventListener('change', function () {
    hideAll();
    const selected = this.value.replace(/\s/g, '');
    const levelDiv = document.getElementById(selected + 'L');
    const expDiv = document.getElementById(selected);

    if (levelDiv) {
      levelDiv.style.display = 'block';
      const levelSelect = levelDiv.querySelector('select');
      if (levelSelect) {
        levelSelect.required = true;
        setupLevelListener(levelSelect, expDiv);
      }
    }
  });

  hideAll();
});

//UPDATE
// UPDATE STAFF SCRIPT
document.addEventListener('DOMContentLoaded', function () {
  const roleSelect = document.getElementById('rolesU');
  const roleSections = ['Doctor', 'Nurse', 'LaboratoryStaff', 'Pharmacist', 'HR'];

  function hideAll() {
    roleSections.forEach(role => {
      const levelDiv = document.getElementById(role + 'LU');
      const expDiv = document.getElementById(role + 'U');

      if (levelDiv) levelDiv.style.display = 'none';
      if (expDiv) expDiv.style.display = 'none';

      const levelSelect = levelDiv?.querySelector('select');
      const expSelect = expDiv?.querySelector('select');
      if (levelSelect) {
        levelSelect.required = false;
        levelSelect.value = ""; // ✅ reset level
      }
      if (expSelect) {
        expSelect.required = false;
        expSelect.value = ""; // ✅ reset expertise
      }
    });
  }

  function setupLevelListener(levelSelect, expDiv) {
    // Remove previous listeners by cloning
    const newSelect = levelSelect.cloneNode(true);
    levelSelect.parentNode.replaceChild(newSelect, levelSelect);

    newSelect.addEventListener('change', function () {
      const selectedIndex = this.selectedIndex;
      const expSelect = expDiv?.querySelector('select');
      if (expDiv) {
        if (selectedIndex === 3 || selectedIndex === 4) {
          expDiv.style.display = 'block';
          if (expSelect) expSelect.required = true;
        } else {
          expDiv.style.display = 'none';
          if (expSelect) expSelect.required = false;
        }
      }
    });

    return newSelect;
  }

  function handleRoleChange(selectedRole, savedLevel = null, savedExp = null, isPrefill = false) {
    hideAll();
    const selected = selectedRole.replace(/\s/g, '');
    const levelDiv = document.getElementById(selected + 'LU');
    const expDiv = document.getElementById(selected + 'U');

    if (levelDiv) {
      levelDiv.style.display = 'block';
      const levelSelect = levelDiv.querySelector('select');
      if (levelSelect) {
        levelSelect.required = true;
        const updatedSelect = setupLevelListener(levelSelect, expDiv);

        // ✅ Only prefill if we're loading existing data (not manual role change)
        if (isPrefill && savedLevel) {
          updatedSelect.value = savedLevel;
          updatedSelect.dispatchEvent(new Event('change')); // show expertise if needed
        }

        if (isPrefill && savedExp && expDiv) {
          const expSelect = expDiv.querySelector('select');
          expDiv.style.display = 'block';
          if (expSelect) expSelect.value = savedExp;
        }
      }
    }
  }

  // 🔹 When role dropdown is changed manually
  roleSelect.addEventListener('change', function () {
    handleRoleChange(this.value, null, null, false); // no prefill
  });

  hideAll();

  // 🔹 When clicking Update button
  document.querySelectorAll('.UpdateStaff').forEach(button => {
    button.addEventListener('click', function () {
      const role = this.getAttribute('data-role');
      const level = this.getAttribute('data-level');
      const expertise = this.getAttribute('data-expertise');

      // Set the role first
      roleSelect.value = role;
      // Prefill saved data (set isPrefill = true)
      handleRoleChange(role, level, expertise, true);
    });
  });
});
