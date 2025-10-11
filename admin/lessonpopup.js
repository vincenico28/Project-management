document.addEventListener('DOMContentLoaded', function () {
  const addLessonPopup = document.getElementById('addLessonPopup');
  const closeAddLessonPopup = document.getElementById('closeAddLessonPopup');
  const addLessonButton = document.querySelector('.AddLessonButton');

  const updateLessonPopup = document.getElementById('updateLessonPopup');
  const closeUpdateLessonPopup = updateLessonPopup.querySelector('#closeAddLessonPopup');
  const updateButtons = document.querySelectorAll('.UpdateLesson');

 // --- ADD LESSON POPUP ---
  addLessonButton.addEventListener('click', () => {
    addLessonPopup.style.display = 'flex';
  });

  closeAddLessonPopup.addEventListener('click', () => {
    addLessonPopup.style.display = 'none';
  });

// --- UPDATE LESSON POPUP ---
updateButtons.forEach((button) => {
    button.addEventListener('click', () => {
      const id = button.getAttribute('data-id');
      const category = button.getAttribute('data-category');
      const url = button.getAttribute('data-url');

      // Show popup
      updateLessonPopup.style.display = 'flex';

      // Fill in form fields
      const categorySelect = updateLessonPopup.querySelector('select[name="category"]');
      const urlInput = updateLessonPopup.querySelector('input[name="url"]');

      categorySelect.value = category;
      urlInput.value = url;

      // Add hidden input for ID (so it gets submitted)
      let hiddenId = updateLessonPopup.querySelector('input[name="id"]');
      if (!hiddenId) {
        hiddenId = document.createElement('input');
        hiddenId.type = 'hidden';
        hiddenId.name = 'id';
        updateLessonPopup.querySelector('form').appendChild(hiddenId);
      }
      hiddenId.value = id;
    });
  });

  closeUpdateLessonPopup.addEventListener('click', () => {
    updateLessonPopup.style.display = 'none';
  });
});

