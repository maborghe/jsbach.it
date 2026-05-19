document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('.concerti-form');

  if (!form) {
    return;
  }

  form.querySelectorAll('[data-concerti-autosubmit]').forEach((control) => {
    control.addEventListener('change', () => {
      if (typeof form.requestSubmit === 'function') {
        form.requestSubmit();
      } else {
        form.submit();
      }
    });
  });
});
