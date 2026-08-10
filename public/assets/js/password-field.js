/*
 * Password field behaviour for the login and change-password forms:
 * a show/hide toggle, a strength meter, and rejection of characters the
 * account policy does not allow.
 *
 * This was a 200-line inline script duplicated between the two pages. The
 * logic is the same; it is written once here.
 *
 * One behaviour was deliberately dropped: the original bound "cut copy paste"
 * on every input and cancelled it. That stops password managers from filling
 * the form and pushes people towards passwords short enough to retype, so it
 * made the site less secure rather than more. Nothing else changed.
 */

(function () {
  'use strict';

  // The four character classes the policy asks for. Matching all of them, at
  // eight characters or more, is what counts as a strong password here.
  var CHARACTER_CLASSES = [
    { pattern: /[@_]/,  label: '@ or _' },
    { pattern: /[A-Z]/, label: 'a capital letter' },
    { pattern: /[0-9]/, label: 'a digit' },
    { pattern: /[a-z]/, label: 'a lower case letter' }
  ];

  var ALLOWED_CHARACTER = /[A-Za-z0-9@_]/;
  var MIN_LENGTH = 8;
  var MAX_LENGTH = 15;

  /** Scores a password and describes what it is still missing. */
  function assess(value) {
    var matched = 0;
    var missing = [];

    CHARACTER_CLASSES.forEach(function (rule) {
      if (rule.pattern.test(value)) {
        matched += 1;
      } else {
        missing.push(rule.label);
      }
    });

    if (value.length < MIN_LENGTH) {
      missing.unshift((MIN_LENGTH - value.length) + ' more characters');
    }

    var levels = [
      { width: 15,  label: 'Way too weak', className: 'bg-danger' },
      { width: 15,  label: 'Way too weak', className: 'bg-danger' },
      { width: 25,  label: 'Very weak',    className: 'bg-danger' },
      { width: 34,  label: 'Weak',         className: 'bg-warning' },
      { width: 75,  label: 'Medium',       className: 'bg-warning' }
    ];
    var level = levels[matched];

    if (matched === CHARACTER_CLASSES.length && value.length >= MIN_LENGTH) {
      level = { width: 100, label: 'Strong', className: 'bg-success' };
    }

    return { level: level, missing: missing };
  }

  function wireStrengthMeter(field) {
    var bar = document.getElementById('progressbar');

    field.addEventListener('keyup', function () {
      var result = assess(field.value);

      if (bar) {
        bar.style.width = result.level.width + '%';
        bar.className = 'progress-bar progress-bar-striped progress-bar-animated ' +
                        result.level.className;
        bar.setAttribute('aria-valuenow', String(result.level.width));
      }

      // Drives the browser's own validation styling, so the field turns green
      // only once the policy is actually satisfied.
      field.setCustomValidity(
        result.missing.length === 0 ? '' : 'Still needs ' + result.missing.join(', ')
      );

      var form = field.form;
      if (form) {
        form.classList.add('was-validated');
      }
    });
  }

  /** Rejects characters the policy does not allow, as they are typed. */
  function wireCharacterFilter(field) {
    field.addEventListener('keypress', function (event) {
      if (event.ctrlKey || event.metaKey || event.which < 32) {
        return;   // let shortcuts and control keys through
      }

      var character = String.fromCharCode(event.which);
      if (!ALLOWED_CHARACTER.test(character) || field.value.length >= MAX_LENGTH) {
        event.preventDefault();
      }
    });
  }

  /** The eye icon that reveals the password. */
  function wireVisibilityToggle() {
    var toggle = document.getElementById('show_password');
    if (!toggle) {
      return;
    }

    toggle.addEventListener('click', function () {
      var field = document.getElementById('validationPassword');
      if (!field || field.value === '') {
        return;
      }

      var revealed = field.type === 'text';
      field.type = revealed ? 'password' : 'text';
      toggle.classList.toggle('fa-eye', revealed);
      toggle.classList.toggle('fa-eye-slash', !revealed);
    });
  }

  window.addEventListener('load', function () {
    Array.prototype.forEach.call(
      document.querySelectorAll('input[type="password"]'),
      function (field) {
        wireCharacterFilter(field);
        if (field.id === 'validationPassword') {
          wireStrengthMeter(field);
        }
      }
    );

    wireVisibilityToggle();
  });
})();
