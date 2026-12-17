/**
 * Client-Side Form Validation & AJAX Submission for Business Enquiries
 */
(function () {
  'use strict';

  var categoryButtons = document.querySelectorAll('[data-select-category]');
  categoryButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var cat = btn.getAttribute('data-select-category');
      var targetFormId = btn.getAttribute('data-form-target');
      var form = document.getElementById(targetFormId);
      if (!form) return;

      var select = form.querySelector('select[name="category"]');
      if (select) select.value = cat;

      var wrapper = btn.closest('[data-enquiry-wrapper]');
      if (wrapper) {
        wrapper.querySelectorAll('[data-select-category]').forEach(function (sibling) {
          sibling.classList.toggle('is-selected', sibling === btn);
        });
      }
    });
  });

  var forms = document.querySelectorAll('[data-enquiry-form]');
  forms.forEach(function (form) {
    var selectEl = form.querySelector('select[name="category"]');
    if (selectEl) {
      selectEl.addEventListener('change', function () {
        var wrapper = form.closest('[data-enquiry-wrapper]');
        if (!wrapper) return;
        wrapper.querySelectorAll('[data-select-category]').forEach(function (chip) {
          chip.classList.toggle('is-selected', chip.getAttribute('data-select-category') === selectEl.value);
        });
      });
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      clearErrors(form);

      var errors = validateForm(form);
      if (Object.keys(errors).length > 0) {
        showErrors(form, errors);
        return;
      }

      var submitBtn = form.querySelector('[data-submit-btn]');
      var statusEl = form.querySelector('[data-form-status]');
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.classList.add('is-loading');
      }
      if (statusEl) {
        statusEl.hidden = true;
        statusEl.className = 'form-status';
      }

      var formData = new FormData(form);

      fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: { 'Accept': 'application/json' }
      })
        .then(function (resp) {
          return resp.json().then(function (data) {
            return { status: resp.status, data: data };
          });
        })
        .then(function (res) {
          var payload = res.data || {};
          if (!res.status || res.status >= 400 || payload.ok === false) {
            if (payload.errors) showErrors(form, payload.errors);
            showStatus(
              statusEl,
              'error',
              payload.message || 'Unable to process your enquiry. Please review the highlighted fields and try again.'
            );
            return;
          }

          if (payload.delivery_status === 'sent') {
            showStatus(statusEl, 'success', payload.message);
            form.reset();
            var tsField = form.querySelector('input[name="form_rendered_at"]');
            if (tsField) tsField.value = String(Math.floor(Date.now() / 1000));
          } else {
            // Honest server disclosure when SMTP is not configured
            showStatus(statusEl, 'notice', payload.message);
          }
        })
        .catch(function () {
          showStatus(
            statusEl,
            'error',
            'A network issue interrupted your submission. Please verify your connection and retry.'
          );
        })
        .finally(function () {
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.classList.remove('is-loading');
          }
        });
    });
  });

  function validateForm(form) {
    var errs = {};
    var name = (form.querySelector('[name="full_name"]').value || '').trim();
    var email = (form.querySelector('[name="email"]').value || '').trim();
    var phone = (form.querySelector('[name="phone"]').value || '').trim();
    var subject = (form.querySelector('[name="subject"]').value || '').trim();
    var message = (form.querySelector('[name="message"]').value || '').trim();

    if (name.length < 2) {
      errs.full_name = 'Please enter your full name (at least 2 characters).';
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      errs.email = 'Please enter a valid email address.';
    }
    if (phone !== '' && !/^[0-9+\-\s()]{7,25}$/.test(phone)) {
      errs.phone = 'Please enter a valid contact number or leave blank.';
    }
    if (subject.length < 4) {
      errs.subject = 'Please provide a brief enquiry subject.';
    }
    if (message.length < 12) {
      errs.message = 'Please share at least a few words describing your enquiry.';
    }
    return errs;
  }

  function clearErrors(form) {
    form.querySelectorAll('.form-control').forEach(function (el) {
      el.classList.remove('is-invalid');
      el.removeAttribute('aria-invalid');
    });
    form.querySelectorAll('.form-error').forEach(function (el) {
      el.textContent = '';
    });
  }

  function showErrors(form, errors) {
    var firstBad = null;
    Object.keys(errors).forEach(function (key) {
      var input = form.querySelector('[name="' + key + '"]');
      var errEl = form.querySelector('[data-error-for="' + key + '"]');
      if (input) {
        input.classList.add('is-invalid');
        input.setAttribute('aria-invalid', 'true');
        if (!firstBad) firstBad = input;
      }
      if (errEl) {
        errEl.textContent = errors[key];
      }
    });
    if (firstBad) firstBad.focus();
  }

  function showStatus(el, type, msg) {
    if (!el) return;
    el.hidden = false;
    el.className = 'form-status form-status--' + type;
    el.textContent = msg;
  }
})();
