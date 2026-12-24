/**
 * RITWIK SACHDEVA PORTFOLIO - 5-SECOND POPUP
 * Initializes safely on DOMContentLoaded and opens the inquiry popup
 * automatically 5000ms after every page load and page refresh.
 */
(function () {
  'use strict';

  const OWNER_EMAIL = 'ritwiksachdeva47@gmail.com';
  const DELAY_MS = 5000;

  let initialized = false;
  let popupTimerId = null;

  function initPopup() {
    if (initialized) return;
    initialized = true;

    injectPopupMarkup();
    bindPopupEvents();

    if (popupTimerId === null) {
      popupTimerId = window.setTimeout(() => {
        openPopup();
      }, DELAY_MS);
    }
  }

  // Safely initialize via DOMContentLoaded (or immediately if document already finished loading)
  document.addEventListener('DOMContentLoaded', initPopup);
  if (document.readyState === 'interactive' || document.readyState === 'complete') {
    initPopup();
  }

  function injectPopupMarkup() {
    if (document.getElementById('five-sec-popup')) return;
    if (!document.body) return;

    const modal = document.createElement('div');
    modal.id = 'five-sec-popup';
    modal.className = 'modal-backdrop';
    modal.setAttribute('role', 'dialog');
    modal.setAttribute('aria-modal', 'true');
    modal.setAttribute('aria-labelledby', 'popup-heading');
    modal.setAttribute('aria-hidden', 'true');

    modal.innerHTML = `
      <div class="popup-card">
        <button type="button" class="popup-close" id="popup-close-btn" aria-label="Close popup">&times;</button>
        <span class="eyebrow eyebrow-pink">Quick Strategy Note</span>
        <h2 id="popup-heading" style="font-size:1.58rem;margin-bottom:8px;">LET'S GROW YOUR BRAND TOGETHER!</h2>
        <p style="font-size:0.95rem;margin-bottom:20px;">Have goals for your next campaign or brand launch? Let's make it happen!</p>

        <form id="popup-inquiry-form" novalidate>
          <div class="form-group">
            <label class="form-label" for="popup-name">Full Name *</label>
            <input class="form-control" id="popup-name" name="name" type="text" placeholder="Your full name" required>
            <div class="field-error"></div>
          </div>

          <div class="form-grid-2">
            <div class="form-group">
              <label class="form-label" for="popup-email">Email *</label>
              <input class="form-control" id="popup-email" name="email" type="email" placeholder="you@example.com" required>
              <div class="field-error"></div>
            </div>
            <div class="form-group">
              <label class="form-label" for="popup-phone">Contact Number *</label>
              <input class="form-control" id="popup-phone" name="phone" type="tel" placeholder="Your phone number" required>
              <div class="field-error"></div>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="popup-website-type">Consulting Focus (Optional)</label>
            <select class="form-control" id="popup-website-type" name="website_type">
              <option value="">Select an option (optional)</option>
              <option value="Brand Strategy">Brand Strategy</option>
              <option value="Digital Marketing Campaign">Digital Marketing Campaign</option>
              <option value="Content & Social Media">Content &amp; Social Media</option>
              <option value="Conversion & Funnel Audit">Conversion &amp; Funnel Audit</option>
              <option value="Full Marketing Retainer">Full Marketing Retainer</option>
              <option value="Other / Consultation">Other / General Consultation</option>
            </select>
            <div class="field-error"></div>
          </div>

          <div class="form-group">
            <label class="form-label" for="popup-message">Message (Optional)</label>
            <textarea class="form-control" id="popup-message" name="message" rows="3" placeholder="Tell me briefly about your brand goals or campaign timeline..."></textarea>
            <div class="field-error"></div>
          </div>

          <button type="submit" class="btn btn-primary" style="width:100%;">
            Send Inquiry
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
          </button>
          <div class="form-feedback" aria-live="polite"></div>
        </form>
      </div>
    `;

    document.body.appendChild(modal);
  }

  function openPopup() {
    const backdrop = document.getElementById('five-sec-popup');
    if (!backdrop) return;

    backdrop.classList.add('is-open');
    backdrop.setAttribute('aria-hidden', 'false');

    const firstInput = document.getElementById('popup-name');
    if (firstInput) {
      window.setTimeout(() => {
        try {
          firstInput.focus({ preventScroll: true });
        } catch (err) {
          firstInput.focus();
        }
      }, 180);
    }
  }

  function closePopup() {
    const backdrop = document.getElementById('five-sec-popup');
    if (!backdrop) return;
    backdrop.classList.remove('is-open');
    backdrop.setAttribute('aria-hidden', 'true');
  }

  function bindPopupEvents() {
    const backdrop = document.getElementById('five-sec-popup');
    const closeBtn = document.getElementById('popup-close-btn');
    const popupForm = document.getElementById('popup-inquiry-form');
    if (!backdrop) return;

    if (closeBtn) {
      closeBtn.addEventListener('click', closePopup);
    }

    backdrop.addEventListener('click', (e) => {
      if (e.target === backdrop) {
        closePopup();
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && backdrop.classList.contains('is-open')) {
        closePopup();
      }
    });

    if (popupForm) {
      popupForm.addEventListener('submit', (e) => {
        e.preventDefault();
        handlePopupSubmit(popupForm);
      });

      popupForm.querySelectorAll('.form-control').forEach((input) => {
        input.addEventListener('input', () => clearError(input));
      });
    }
  }

  function clearError(field) {
    field.classList.remove('is-invalid');
    const errEl = field.parentElement ? field.parentElement.querySelector('.field-error') : null;
    if (errEl) {
      errEl.textContent = '';
      errEl.classList.remove('is-visible');
    }
  }

  function setError(field, msg) {
    field.classList.add('is-invalid');
    const errEl = field.parentElement ? field.parentElement.querySelector('.field-error') : null;
    if (errEl) {
      errEl.textContent = msg;
      errEl.classList.add('is-visible');
    }
  }

  async function handlePopupSubmit(form) {
    const nameEl = form.querySelector('[name="name"]');
    const emailEl = form.querySelector('[name="email"]');
    const phoneEl = form.querySelector('[name="phone"]');
    const typeEl = form.querySelector('[name="website_type"]');
    const msgEl = form.querySelector('[name="message"]');
    const feedback = form.querySelector('.form-feedback');
    const submitBtn = form.querySelector('button[type="submit"]');

    [nameEl, emailEl, phoneEl].forEach((el) => el && clearError(el));

    let firstInvalid = null;
    const nameVal = nameEl ? nameEl.value.trim() : '';
    const emailVal = emailEl ? emailEl.value.trim() : '';
    const phoneVal = phoneEl ? phoneEl.value.trim() : '';

    if (!nameVal) {
      setError(nameEl, 'Full Name is required.');
      firstInvalid = firstInvalid || nameEl;
    }
    if (!emailVal || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
      setError(emailEl, 'Please enter a valid email address.');
      firstInvalid = firstInvalid || emailEl;
    }
    if (!phoneVal || phoneVal.replace(/\D/g, '').length < 7 || phoneVal.replace(/\D/g, '').length > 15) {
      setError(phoneEl, 'Please enter a valid contact number (7–15 digits).');
      firstInvalid = firstInvalid || phoneEl;
    }

    if (firstInvalid) {
      if (feedback) {
        feedback.className = 'form-feedback is-error';
        feedback.textContent = 'Please fill in all required fields correctly.';
      }
      firstInvalid.focus();
      return;
    }

    const bodyLines = [
      'Hello Ritwik,',
      '',
      `Name: ${nameVal}`,
      `Email: ${emailVal}`,
      `Contact Number: ${phoneVal}`
    ];
    if (typeEl && typeEl.value) bodyLines.push(`Consulting Focus: ${typeEl.value}`);
    if (msgEl && msgEl.value.trim()) {
      bodyLines.push('', 'Message:', msgEl.value.trim());
    }

    const subject = encodeURIComponent(`Marketing Consulting Inquiry from ${nameVal}`);
    const body = encodeURIComponent(bodyLines.join('\n'));
    const mailtoUrl = `mailto:${OWNER_EMAIL}?subject=${subject}&body=${body}`;

    const formData = new FormData(form);
    formData.set('source_form', 'popup');
    formData.set('page_url', window.location.pathname || '');

    if (submitBtn) submitBtn.disabled = true;

    try {
      const res = await fetch('submit-enquiry.php', {
        method: 'POST',
        body: formData
      });
      const contentType = res.headers.get('content-type') || '';
      if (!contentType.includes('application/json')) {
        throw new Error('non-json-response');
      }
      const data = await res.json();
      if (res.ok && data && data.ok) {
        if (feedback) {
          feedback.className = 'form-feedback is-success';
          feedback.innerHTML =
            `Thank you, <strong>${escapeHtml(nameVal)}</strong>! Your inquiry has been saved and Ritwik&rsquo;s team will reach out shortly.`;
        }
        form.reset();
      } else if (res.status === 422 && data && data.message) {
        if (feedback) {
          feedback.className = 'form-feedback is-error';
          feedback.textContent = data.message;
        }
      } else if (feedback) {
        feedback.className = 'form-feedback is-error';
        feedback.innerHTML =
          `${escapeHtml((data && data.message) || 'Could not save to database.')} ` +
          `<a href="${mailtoUrl}" style="text-decoration:underline;font-weight:600;color:inherit;">Send via your email app instead</a>.`;
      }
    } catch (err) {
      if (feedback) {
        feedback.className = 'form-feedback is-success';
        feedback.innerHTML =
          `Thank you, <strong>${escapeHtml(nameVal)}</strong>! Your inquiry is ready to send to <strong>${OWNER_EMAIL}</strong>. ` +
          `<a href="${mailtoUrl}" style="text-decoration:underline;font-weight:600;color:inherit;">Click here if your mail app did not open automatically</a>.`;
      }
      form.reset();
      window.setTimeout(() => {
        window.location.href = mailtoUrl;
      }, 120);
    } finally {
      if (submitBtn) submitBtn.disabled = false;
    }
  }

  function escapeHtml(str) {
    return str
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }
})();
