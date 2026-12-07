$(document).ready(function () {

    // ---------- Dark mode (remembered) ----------
    try {
        if (localStorage.getItem('theme') === 'dark') { $('body').addClass('dark'); }
    } catch (e) {}

    $('#themeToggle').on('click', function () {
        $('body').toggleClass('dark');
        try {
            localStorage.setItem('theme', $('body').hasClass('dark') ? 'dark' : 'light');
        } catch (e) {}
    });

    // ---------- Dependent dropdown: workshop -> slots ----------
    const slots = {
        'Web Development with PHP':     ['Sat 10:00 AM - 1:00 PM', 'Sat 2:00 PM - 5:00 PM'],
        'AI & Machine Learning Basics': ['Sat 10:00 AM - 1:00 PM', 'Sun 10:00 AM - 1:00 PM'],
        'Cloud Computing 101':          ['Sun 10:00 AM - 1:00 PM', 'Sun 2:00 PM - 5:00 PM'],
        'Cybersecurity Essentials':     ['Sat 2:00 PM - 5:00 PM', 'Sun 2:00 PM - 5:00 PM']
    };

    function loadSlots(preselect) {
        const list = slots[$('#workshop').val()];
        const $slot = $('#slot').empty();
        if (!list) {
            $slot.append('<option value="">Select a workshop first</option>');
            return;
        }
        $slot.append('<option value="">Select a slot</option>');
        list.forEach(function (s) {
            $slot.append($('<option>').val(s).text(s));
        });
        if (preselect) { $slot.val(preselect); }
    }

    $('#workshop').on('change', function () { loadSlots(); });
    loadSlots($('#slot').data('selected'));   // restore after a server-side error

    // ---------- Character counter ----------
    function updateCount() { $('#charCount').text($('#expectations').val().length); }
    $('#expectations').on('input', updateCount);
    updateCount();

    // ---------- Live validation ----------
    const rules = {
        name:   { test: v => /^[A-Za-z][A-Za-z .']{2,59}$/.test(v), msg: 'Enter a valid name (letters only, 3-60 characters).' },
        usn:    { test: v => /^[0-9][A-Za-z]{2}[0-9]{2}[A-Za-z]{2}[0-9]{3}$/.test(v), msg: 'USN format should look like 2KA22CS001.' },
        email:  { test: v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v), msg: 'Enter a valid email address.' },
        mobile: { test: v => /^[6-9][0-9]{9}$/.test(v), msg: 'Enter a valid 10-digit mobile number.' },
        branch: { test: v => v !== '', msg: 'Please select your branch.' },
        year:   { test: v => v !== '', msg: 'Please select your year.' },
        workshop: { test: v => v !== '', msg: 'Please select a workshop.' },
        slot:   { test: v => v !== '', msg: 'Please select a slot.' }
    };

    function showError($el, msg) {
        $el.removeClass('valid').addClass('invalid');
        let $m = $el.siblings('.error-msg');
        if (!$m.length) { $m = $('<span class="error-msg"></span>').insertAfter($el); }
        $m.text(msg);
    }
    function showOk($el) {
        $el.removeClass('invalid').addClass('valid');
        $el.siblings('.error-msg').remove();
    }

    function validateField(id) {
        const $el = $('#' + id);
        const v = $.trim($el.val());
        if (rules[id].test(v)) { showOk($el); return true; }
        showError($el, rules[id].msg);
        return false;
    }

    $.each(rules, function (id) {
        $('#' + id).on('blur change', function () { validateField(id); });
    });

    // Force digits only in mobile, uppercase in USN
    $('#mobile').on('input', function () { this.value = this.value.replace(/\D/g, ''); });
    $('#usn').on('input', function () { this.value = this.value.toUpperCase(); });

    // ---------- Submit ----------
    $('#regForm').on('submit', function (event) {
        let ok = true;
        $.each(rules, function (id) { if (!validateField(id)) { ok = false; } });

        if (!$('input[name="level"]:checked').length) {
            ok = false;
            if (!$('input[name="level"]').closest('.field').find('.error-msg').length) {
                $('<span class="error-msg">Please choose your experience level.</span>')
                    .appendTo($('input[name="level"]').closest('.field'));
            }
        }
        if (!$('input[name="interests[]"]:checked').length) {
            ok = false;
            if (!$('input[name="interests[]"]').closest('.field').find('.error-msg').length) {
                $('<span class="error-msg">Select at least one topic.</span>')
                    .appendTo($('input[name="interests[]"]').closest('.field'));
            }
        }

        if (!ok) {
            event.preventDefault();
            const $first = $('.invalid, .error-msg').first();
            if ($first.length) {
                $('html, body').animate({ scrollTop: $first.offset().top - 120 }, 300);
            }
        }
    });

    $('input[name="level"]').on('change', function () {
        $(this).closest('.field').find('.error-msg').remove();
    });
    $('input[name="interests[]"]').on('change', function () {
        $(this).closest('.field').find('.error-msg').remove();
    });

    $('#regForm').on('reset', function () {
        $('.valid, .invalid').removeClass('valid invalid');
        $('.error-msg').remove();
        setTimeout(function () { loadSlots(); updateCount(); }, 0);
    });
});
