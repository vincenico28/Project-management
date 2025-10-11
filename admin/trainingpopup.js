document.addEventListener('DOMContentLoaded', function () {
  const addTrainingPopup = document.getElementById('addTrainingPopup');
  const closeAddTrainingPopup = document.getElementById('closeAddTrainingPopup');
  const addTrainingButton = document.querySelector('.AddTrainingButton');

  const updateTrainingPopup = document.getElementById('updateTrainingPopup');
  const closeUpdateTrainingPopup = updateTrainingPopup.querySelector('#closeAddTrainingPopup');
  const updateButtons = document.querySelectorAll('.UpdateTraining');

  // --- ADD TRAINING POPUP ---
  addTrainingButton.addEventListener('click', () => {
    addTrainingPopup.style.display = 'flex';
  });

  closeAddTrainingPopup.addEventListener('click', () => {
    addTrainingPopup.style.display = 'none';
  });

  // --- UPDATE TRAINING POPUP ---
  updateButtons.forEach((button) => {
    button.addEventListener('click', () => {
      const id = button.getAttribute('data-id');
      const category = button.getAttribute('data-category');
      const url = button.getAttribute('data-url');

      // Show popup
      updateTrainingPopup.style.display = 'flex';

      // Fill in form fields
      const categorySelect = updateTrainingPopup.querySelector('select[name="category"]');
      const urlInput = updateTrainingPopup.querySelector('input[name="url"]');

      categorySelect.value = category;
      urlInput.value = url;

      // Add hidden input for ID (so it gets submitted)
      let hiddenId = updateTrainingPopup.querySelector('input[name="id"]');
      if (!hiddenId) {
        hiddenId = document.createElement('input');
        hiddenId.type = 'hidden';
        hiddenId.name = 'id';
        updateTrainingPopup.querySelector('form').appendChild(hiddenId);
      }
      hiddenId.value = id;
    });
  });

  closeUpdateTrainingPopup.addEventListener('click', () => {
    updateTrainingPopup.style.display = 'none';
  });
});
