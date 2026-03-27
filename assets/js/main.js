/* ====================================================
   DriveEasy Car Rental — main.js
   ==================================================== */

document.addEventListener('DOMContentLoaded', () => {

    // ──────────────────────────────────────────────
    // 1. Bootstrap form validation (client-side)
    // ──────────────────────────────────────────────
    document.querySelectorAll('form.needs-validation').forEach(form => {
        form.addEventListener('submit', e => {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // ──────────────────────────────────────────────
    // 2. Password show/hide toggle
    // ──────────────────────────────────────────────
    const toggleBtn  = document.getElementById('togglePassword');
    const toggleIcon = document.getElementById('toggleIcon');
    const pwInput    = document.getElementById('password');

    if (toggleBtn && pwInput) {
        toggleBtn.addEventListener('click', () => {
            const isHidden = pwInput.type === 'password';
            pwInput.type   = isHidden ? 'text' : 'password';
            toggleIcon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    }

    // ──────────────────────────────────────────────
    // 3. Password strength indicator
    // ──────────────────────────────────────────────
    const passwordInput   = document.getElementById('password');
    const strengthBar     = document.getElementById('passwordStrength');

    if (passwordInput && strengthBar) {
        passwordInput.addEventListener('input', () => {
            const val = passwordInput.value;
            let score = 0;
            if (val.length >= 8)              score++;
            if (/[A-Z]/.test(val))             score++;
            if (/[0-9]/.test(val))             score++;
            if (/[^A-Za-z0-9]/.test(val))      score++;

            const levels = [
                { w: '0%',   bg: 'transparent', label: '' },
                { w: '25%',  bg: '#EF4444',      label: 'Weak' },
                { w: '50%',  bg: '#F59E0B',      label: 'Fair' },
                { w: '75%',  bg: '#3B82F6',      label: 'Good' },
                { w: '100%', bg: '#10B981',      label: 'Strong' },
            ];

            const lvl = levels[score];
            strengthBar.style.width      = lvl.w;
            strengthBar.style.background = lvl.bg;
            strengthBar.title            = lvl.label;
        });
    }

    // ──────────────────────────────────────────────
    // 4. Password confirm match hint
    // ──────────────────────────────────────────────
    const confirmInput = document.getElementById('confirm');
    const confirmMsg   = document.getElementById('confirmMsg');

    if (confirmInput && confirmMsg && passwordInput) {
        confirmInput.addEventListener('input', () => {
            if (confirmInput.value === passwordInput.value) {
                confirmMsg.textContent = '✔ Passwords match';
                confirmMsg.className = 'form-text text-success';
            } else {
                confirmMsg.textContent = '✘ Passwords do not match';
                confirmMsg.className = 'form-text text-danger';
            }
        });
    }

    // ──────────────────────────────────────────────
    // 5. Auto-dismiss alerts after 5 s
    // ──────────────────────────────────────────────
    document.querySelectorAll('.alert.fade.show').forEach(alert => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }, 5000);
    });

    // ──────────────────────────────────────────────
    // 6. Vehicle number uppercase
    // ──────────────────────────────────────────────
    document.querySelectorAll('input#vehicle_number').forEach(el => {
        el.addEventListener('input', () => {
            const pos = el.selectionStart;
            el.value  = el.value.toUpperCase();
            el.setSelectionRange(pos, pos);
        });
    });

    // ──────────────────────────────────────────────
    // 7. Live cost calculation in booking forms
    // ──────────────────────────────────────────────
    document.querySelectorAll('.booking-form').forEach(form => {
        const daysSelect  = form.querySelector('select[name="days"]');
        // Rent info is already pre-calculated in the <option> text, so this just ensures
        // the form has at least one selection before submit
        if (daysSelect) {
            daysSelect.addEventListener('change', () => {
                form.classList.remove('was-validated');
            });
        }
    });
});
