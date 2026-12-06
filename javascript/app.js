(() => {
  'use strict';

  const menuToggle = document.querySelector('.menu-toggle');
  const primaryNavigation = document.querySelector('#primary-navigation');
  const reservationForm = document.querySelector('#reservation-form');
  const reservationDate = document.querySelector('#reservation-date');
  const csrfInput = document.querySelector('#csrf-token');
  const formStatus = document.querySelector('#form-status');
  const submitButton = document.querySelector('#reservation-submit');
  const phoneInput = document.querySelector('#customer-phone');
  const imageDialog = document.querySelector('#image-dialog');
  const dialogImage = document.querySelector('#dialog-image');
  const dialogCaption = document.querySelector('#dialog-caption');

  const todayInNairobi = () => {
    const parts = new Intl.DateTimeFormat('en-CA', {
      timeZone: 'Africa/Nairobi', year: 'numeric', month: '2-digit', day: '2-digit'
    }).formatToParts(new Date());
    const values = Object.fromEntries(parts.map(({ type, value }) => [type, value]));
    return `${values.year}-${values.month}-${values.day}`;
  };

  if (reservationDate) reservationDate.min = todayInNairobi();
  const year = document.querySelector('#current-year');
  if (year) year.textContent = String(new Date().getFullYear());

  const closeNavigation = () => {
    if (!menuToggle || !primaryNavigation) return;
    menuToggle.setAttribute('aria-expanded', 'false');
    primaryNavigation.classList.remove('is-open');
    document.body.classList.remove('nav-open');
  };

  if (menuToggle && primaryNavigation) {
    menuToggle.addEventListener('click', () => {
      const willOpen = menuToggle.getAttribute('aria-expanded') !== 'true';
      menuToggle.setAttribute('aria-expanded', String(willOpen));
      primaryNavigation.classList.toggle('is-open', willOpen);
      document.body.classList.toggle('nav-open', willOpen && window.matchMedia('(max-width: 680px)').matches);
    });
    primaryNavigation.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeNavigation));
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') closeNavigation();
    });
    window.addEventListener('resize', () => {
      if (window.innerWidth > 680) closeNavigation();
    });
  }

  const setStatus = (message, state = '') => {
    if (!formStatus) return;
    formStatus.textContent = message;
    if (state) formStatus.dataset.state = state;
    else delete formStatus.dataset.state;
  };

  const refreshCsrfToken = async () => {
    if (!csrfInput || !reservationForm) return;
    try {
      const endpoint = new URL(reservationForm.action, window.location.href);
      endpoint.searchParams.set('action', 'csrf');
      const response = await fetch(endpoint, {
        method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }
      });
      const result = await response.json();
      if (!response.ok || !result.csrf_token) throw new Error('Token request failed.');
      csrfInput.value = result.csrf_token;
    } catch (error) {
      setStatus('The booking form is not connected yet. Please refresh the page and try again.', 'error');
    }
  };

  if (reservationForm) {
    refreshCsrfToken();

    if (phoneInput) {
      phoneInput.addEventListener('input', () => {
        const cleaned = phoneInput.value.trim();
        const valid = cleaned === '' || /^\+?[0-9][0-9\s().-]{6,22}$/.test(cleaned);
        phoneInput.setCustomValidity(valid ? '' : 'Enter a valid phone number, including its country code.');
      });
    }

    reservationForm.addEventListener('submit', async (event) => {
      event.preventDefault();
      setStatus('');
      reservationForm.querySelectorAll('[aria-invalid="true"]').forEach((field) => field.removeAttribute('aria-invalid'));

      if (!reservationForm.reportValidity()) return;
      if (!csrfInput.value) await refreshCsrfToken();
      if (!csrfInput.value) {
        setStatus('The booking form could not start securely. Please refresh and try again.', 'error');
        return;
      }

      const websiteTrap = reservationForm.querySelector('[name="website"]');
      if (websiteTrap && websiteTrap.value) return;

      submitButton.disabled = true;
      submitButton.setAttribute('aria-busy', 'true');
      setStatus('Sending your request…');

      try {
        const response = await fetch(reservationForm.action, {
          method: 'POST',
          body: new FormData(reservationForm),
          credentials: 'same-origin',
          headers: { Accept: 'application/json' }
        });
        const result = await response.json();
        if (!response.ok) {
          if (result.errors && typeof result.errors === 'object') {
            Object.entries(result.errors).forEach(([name, message]) => {
              const field = reservationForm.elements.namedItem(name);
              if (field instanceof HTMLElement) {
                field.setAttribute('aria-invalid', 'true');
              }
            });
          }
          throw new Error(result.message || 'We could not save your request. Please check the form and try again.');
        }
        setStatus(result.message || 'Your request has been saved. We’ll be in touch to confirm it.', 'success');
        reservationForm.reset();
        if (reservationDate) reservationDate.min = todayInNairobi();
        await refreshCsrfToken();
      } catch (error) {
        setStatus(error.message || 'Something went wrong. Please try again.', 'error');
      } finally {
        submitButton.disabled = false;
        submitButton.removeAttribute('aria-busy');
      }
    });

    reservationForm.querySelectorAll('input, select, textarea').forEach((field) => {
      field.addEventListener('input', () => {
        if (field.hasAttribute('aria-invalid') && field.checkValidity()) {
          field.removeAttribute('aria-invalid');
          field.setCustomValidity('');
        }
      });
      field.addEventListener('change', () => {
        if (field.hasAttribute('aria-invalid') && field.checkValidity()) {
          field.removeAttribute('aria-invalid');
          field.setCustomValidity('');
        }
      });
    });
  }

  if (imageDialog && dialogImage && dialogCaption) {
    document.querySelectorAll('.gallery__item').forEach((button) => {
      button.addEventListener('click', () => {
        dialogImage.src = button.dataset.full || '';
        dialogImage.alt = button.dataset.alt || '';
        dialogCaption.textContent = button.querySelector('span')?.textContent || '';
        if (typeof imageDialog.showModal === 'function') imageDialog.showModal();
      });
    });
    imageDialog.querySelector('.image-dialog__close')?.addEventListener('click', () => imageDialog.close());
    imageDialog.addEventListener('click', (event) => {
      if (event.target === imageDialog) imageDialog.close();
    });
    imageDialog.addEventListener('close', () => {
      dialogImage.src = '';
    });
  }
})();
