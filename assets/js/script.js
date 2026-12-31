/**
 * AdmitSpark - Client-Side jQuery Interactions & Validation
 */
$(function () {
    'use strict';

    // Mobile Navigation Drawer
    $('#asBurger').on('click', function () {
        var $nav = $('#asNav');
        var expanded = $nav.toggleClass('is-open').hasClass('is-open');
        $(this).attr('aria-expanded', expanded ? 'true' : 'false');
    });

    // Dismiss Flash Messages
    $('.as-alert-close').on('click', function () {
        $(this).closest('.as-alert').fadeOut(180);
    });

    function setFieldError($field, message) {
        var $wrap = $field.closest('.as-field');
        $wrap.toggleClass('has-error', Boolean(message));
        $wrap.find('.as-error-msg').text(message || '');
    }

    // Clear error while editing
    $('#personalForm, #academicForm').on('input change', 'input, select, textarea', function () {
        setFieldError($(this), '');
    });

    // Mobile digits filter
    $('#mobile').on('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
    });

    // Step 1 Client-Side Validation
    $('#personalForm').on('submit', function (e) {
        var valid = true;

        var $name = $('#full_name');
        var nameVal = $.trim($name.val());
        if (nameVal.length < 2) {
            setFieldError($name, 'Please enter your full name (at least 2 characters).');
            valid = false;
        }

        var $dob = $('#dob');
        if (!$dob.val()) {
            setFieldError($dob, 'Please select your date of birth.');
            valid = false;
        }

        var $gender = $('#gender');
        if (!$gender.val()) {
            setFieldError($gender, 'Please select your gender.');
            valid = false;
        }

        var $email = $('#email');
        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test($.trim($email.val()))) {
            setFieldError($email, 'Enter a valid email address.');
            valid = false;
        }

        var $mobile = $('#mobile');
        if (!/^\d{10}$/.test($.trim($mobile.val()))) {
            setFieldError($mobile, 'Enter a valid 10-digit Indian mobile number.');
            valid = false;
        }

        var $nat = $('#nationality');
        if ($.trim($nat.val()).length < 2) {
            setFieldError($nat, 'Please enter your nationality.');
            valid = false;
        }

        if (!valid) {
            e.preventDefault();
            var $firstErr = $('.has-error').first();
            if ($firstErr.length) {
                $('html, body').animate({ scrollTop: $firstErr.offset().top - 100 }, 240);
            }
        }
    });

    // Step 2 Document Selection Display + Client-Side Size/Type Check
    $('#document').on('change', function () {
        var input = this;
        var $drop = $('#dropzoneBox');
        var $label = $('#fileLabel');
        setFieldError($(this), '');

        if (input.files && input.files.length > 0) {
            var file = input.files[0];
            var ext = file.name.split('.').pop().toLowerCase();
            var allowed = ['pdf', 'jpg', 'jpeg', 'png'];
            var kb = (file.size / 1024).toFixed(1);

            if ($.inArray(ext, allowed) === -1) {
                setFieldError($(this), 'Only PDF, JPG, JPEG, and PNG files are allowed.');
                $label.text('Unsupported format selected');
                $drop.removeClass('has-file');
                return;
            }
            if (file.size > 2097152) {
                setFieldError($(this), 'File size exceeds 2 MB maximum.');
                $label.text(file.name + ' (too large)');
                $drop.removeClass('has-file');
                return;
            }
            $label.text('Selected: ' + file.name + ' (' + kb + ' KB)');
            $drop.addClass('has-file');
        }
    });

    // Step 2 Validation
    $('#academicForm').on('submit', function (e) {
        var valid = true;

        var $course = $('#course');
        if (!$course.val()) {
            setFieldError($course, 'Please select a course.');
            valid = false;
        }

        var $qual = $('#qualification');
        if (!$qual.val()) {
            setFieldError($qual, 'Please select your highest qualification.');
            valid = false;
        }

        var $year = $('#passing_year');
        var yr = parseInt($year.val(), 10);
        var maxYr = new Date().getFullYear() + 1;
        if (!/^\d{4}$/.test($.trim($year.val())) || yr < 1980 || yr > maxYr) {
            setFieldError($year, 'Enter a valid year between 1980 and ' + maxYr + '.');
            valid = false;
        }

        var $inst = $('#institution');
        if ($.trim($inst.val()).length < 3) {
            setFieldError($inst, 'Please enter your school or college name.');
            valid = false;
        }

        var $addr = $('#address');
        if ($.trim($addr.val()).length < 10) {
            setFieldError($addr, 'Please provide a complete residential address (min 10 characters).');
            valid = false;
        }

        var $decl = $('#declaration');
        if (!$decl.is(':checked')) {
            setFieldError($decl, 'Please check the declaration box to proceed.');
            valid = false;
        }

        if (!valid) {
            e.preventDefault();
            var $firstErr = $('.has-error').first();
            if ($firstErr.length) {
                $('html, body').animate({ scrollTop: $firstErr.offset().top - 100 }, 240);
            }
        }
    });

    // Print Confirmation Summary
    $('#printReceiptBtn').on('click', function () {
        window.print();
    });
});
