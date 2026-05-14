document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('.bibliografia-form');

  if (!form) {
    return;
  }

  const minYear = form.querySelector('#bibliografia_anno_da');
  const maxYear = form.querySelector('#bibliografia_anno_a');

  function syncMaxYearOptions() {
    if (!minYear || !maxYear) {
      return;
    }

    const minValue = Number.parseInt(minYear.value, 10);
    const maxValue = Number.parseInt(maxYear.value, 10);

    maxYear.querySelectorAll('option').forEach((option) => {
      option.disabled = Number.parseInt(option.value, 10) < minValue;
    });

    if (maxValue < minValue) {
      maxYear.value = String(minValue);
    }
  }

  syncMaxYearOptions();
  minYear?.addEventListener('change', syncMaxYearOptions);

  form.querySelectorAll('[data-bibliografia-autosubmit]').forEach((control) => {
    control.addEventListener('change', () => {
      if (typeof form.requestSubmit === 'function') {
        form.requestSubmit();
      } else {
        form.submit();
      }
    });
  });
});
