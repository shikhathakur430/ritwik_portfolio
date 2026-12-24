/**
 * RITWIK SACHDEVA PORTFOLIO - FORMS & MAILTO HANDLER
 * Validates the main Contact Page form, pre-footer compact forms on all 5 pages,
 * and auto-selects the requested service from ?service= query parameters.
 */
(function () {
  'use strict';

  const OWNER_EMAIL = 'ritwiksachdeva47@gmail.com';

  document.addEventListener('DOMContentLoaded', () => {
    prefillServiceFromUrl();
    initManagedForms();
  });

  function prefillServiceFromUrl() {
    const params = new URLSearchParams(window.location.search);
    const serviceParam = params.get('service');
    if (!serviceParam) return;

    const selectEl = document.getElementById('contact-service');
    if (!selectEl) return;

    const normalized = serviceParam.trim().toLowerCase();
    Array.from(selectEl.options).forEach((opt) => {
      if (opt.value.toLowerCase() === normalized || opt.textContent.trim().toLowerCase() === normalized) {
        selectEl.value = opt.value;
      }
    });
  }

  function initManagedForms() {
    const forms = document.querySelectorAll('form[data-portfolio-form]');
    forms.forEach((form) => {
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        handleFormSubmit(form);
      });

      // Clear validation state as user types
      form.querySelectorAll('.form-control').forEach((input) => {
        input.addEventListener('input', () => clearFieldError(input));
      });
    });
  }

  function validateField(field) {
    const value = field.value.trim();
    const isRequired = field.hasAttribute('required');
    const type = field.getAttribute('type') || field.tagName.toLowerCase();

    if (isRequired && !value) {
      return 'This field is required.';
    }

    if (value && type === 'email') {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(value)) {
        return 'Please enter a valid email address.';
      }
    }

    if (value && type === 'tel') {
      const digits = value.replace(/\D/g, '');
      if (digits.length < 7 || digits.length > 15) {
        return 'Please enter a valid phone number (7–15 digits).';
      }
    }

    return '';
  }

  function showFieldError(field, message) {
    field.classList.add('is-invalid');
    const errorEl = field.parentElement ? field.parentElement.querySelector('.field-error') : null;
    if (errorEl) {
      errorEl.textContent = message;
      errorEl.classList.add('is-visible');
    }
  }

  function clearFieldError(field) {
    field.classList.remove('is-invalid');
    const errorEl = field.parentElement ? field.parentElement.querySelector('.field-error') : null;
    if (errorEl) {
      errorEl.textContent = '';
      errorEl.classList.remove('is-visible');
    }
  }

  function ensureFeedbackEl(form) {
    let feedback = form.querySelector('.form-feedback');
    if (!feedback) {
      feedback = document.createElement('div');
      feedback.className = 'form-feedback';
      feedback.setAttribute('aria-live', 'polite');
      form.appendChild(feedback);
    }
    return feedback;
  }

  async function handleFormSubmit(form) {
    const fields = Array.from(form.querySelectorAll('.form-control'));
    const feedback = ensureFeedbackEl(form);
    const submitBtn = form.querySelector('button[type="submit"]');
    let firstInvalid = null;
    let hasErrors = false;

    fields.forEach((field) => {
      const err = validateField(field);
      if (err) {
        hasErrors = true;
        showFieldError(field, err);
        if (!firstInvalid) firstInvalid = field;
      } else {
        clearFieldError(field);
      }
    });

    if (hasErrors) {
      feedback.className = 'form-feedback is-error';
      feedback.textContent = 'Please check the highlighted fields before submitting.';
      if (firstInvalid) firstInvalid.focus();
      return;
    }

    const formData = new FormData(form);
    const name = (formData.get('name') || '').toString().trim();
    const email = (formData.get('email') || '').toString().trim();
    const phone = (formData.get('phone') || '').toString().trim();
    const service = (formData.get('service') || '').toString().trim();
    const budget = (formData.get('budget') || '').toString().trim();
    const websiteType = (formData.get('website_type') || '').toString().trim();
    const message = (formData.get('message') || '').toString().trim();

    const pathLower = (window.location.pathname || '').toLowerCase();
    let derivedSource = form.getAttribute('data-portfolio-form') || 'main';
    if (pathLower.includes('contact')) {
      derivedSource = 'contact_page';
    } else if (pathLower.includes('projects')) {
      derivedSource = 'project_enquiry';
    } else if (pathLower.includes('services') || pathLower.includes('brand-strategy') || pathLower.includes('-in-delhi')) {
      derivedSource = 'service_enquiry';
    }
    formData.set('source_form', derivedSource);
    formData.set('page_url', window.location.pathname || '');

    const lines = [
      `Hello Ritwik,`,
      ``,
      `Name: ${name}`,
      `Email: ${email}`
    ];
    if (phone) lines.push(`Phone: ${phone}`);
    if (service) lines.push(`Service Interested In: ${service}`);
    if (websiteType) lines.push(`Consulting Focus: ${websiteType}`);
    if (budget) lines.push(`Estimated Budget: ${budget}`);
    if (message) {
      lines.push(``);
      lines.push(`Brand / Campaign Details:`);
      lines.push(message);
    }

    const subject = encodeURIComponent(
      `Marketing Consultation Inquiry from ${name}${service ? ' — ' + service : ''}`
    );
    const body = encodeURIComponent(lines.join('\n'));
    const mailtoUrl = `mailto:${OWNER_EMAIL}?subject=${subject}&body=${body}`;

    const origBtnText = submitBtn ? submitBtn.textContent : '';
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.textContent = 'Sending...';
    }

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
        feedback.className = 'form-feedback is-success';
        feedback.innerHTML =
          `Thank you, <strong>${escapeHtml(name)}</strong>! Your enquiry has been saved and Ritwik&rsquo;s team will get back to you shortly.`;
        form.reset();
      } else if (res.status === 422 && data && data.message) {
        feedback.className = 'form-feedback is-error';
        feedback.textContent = data.message;
      } else {
        feedback.className = 'form-feedback is-error';
        feedback.innerHTML =
          `${escapeHtml((data && data.message) || 'Could not save to database.')} ` +
          `<a href="${mailtoUrl}" style="text-decoration:underline;font-weight:600;color:inherit;">Send via your email app instead</a>.`;
      }
    } catch (err) {
      // Static HTML fallback when PHP server is not running
      feedback.className = 'form-feedback is-success';
      feedback.innerHTML =
        `Thank you, <strong>${escapeHtml(name)}</strong>! Your inquiry is ready to send via your email app to <strong>${OWNER_EMAIL}</strong>. ` +
        `<a href="${mailtoUrl}" style="text-decoration:underline;font-weight:600;color:inherit;">Click here if your mail app did not open automatically</a>.`;
      window.location.href = mailtoUrl;
      form.reset();
    } finally {
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.textContent = origBtnText;
      }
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

  // Expose validator helper for popup.js
  window.PortfolioForms = {
    validateField,
    showFieldError,
    clearFieldError,
    handleFormSubmit
  };
})();
