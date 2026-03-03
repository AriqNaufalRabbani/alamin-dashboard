
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

const Toast = Swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.onmouseenter = Swal.stopTimer;
        toast.onmouseleave = Swal.resumeTimer;
    }
});

/** Toast notifikasi kustom (bukan Bootstrap .toast) */
export function aimToast(type, title, msg) {
    const icons = { success: 'bi-check-lg', error: 'bi-x-lg', info: 'bi-info-lg' };
    const typeClass = { success: 'aim-toast-success', error: 'aim-toast-error' };
    const el = document.createElement('div');
    el.className = `aim-toast-item ${typeClass[type] ?? ''}`;
    el.innerHTML = `
        <div class="aim-toast-icon"><i class="bi ${icons[type] ?? icons.info}"></i></div>
        <div>
          <div class="aim-toast-title">${title}</div>
          <div class="aim-toast-msg">${msg}</div>
        </div>
        <button class="aim-toast-close" onclick="aimDismissToast(this)">
          <i class="bi bi-x"></i>
        </button>
      `;
    document.getElementById('aim-toast-stack').appendChild(el);
    setTimeout(() => aimDismissToast(el.querySelector('.aim-toast-close')), 4000);
}

function aimDismissToast(closeBtn) {
    const el = closeBtn.closest('.aim-toast-item');
    if (!el) return;
    el.classList.add('aim-toast-hiding');
    setTimeout(() => el.remove(), 260);
}

/** Validasi form Bootstrap */
export function aimValidateForm(form) {
    if (!form.checkValidity()) {
        form.classList.add('was-validated');
        return false;
    }
    return true;
}

export function aimResetForm(form) {
    form.reset();
    form.classList.remove('was-validated');
}

/* ─── aim-* Helper Functions ───────────────── */
export function aimShowLoading(form) {
    var btn = $(form).find(".btn-submit").get(0);

    $(form).addClass('aim-visible');
    $(btn)
        .addClass('aim-is-loading')
        .prop('disabled', true)
        .find('.aim-btn-label')
        .text('Menyimpan...');
}

export function aimHideLoading(form, state = '') {
    var btn = $(form).find(".btn-submit").get(0);

    $(form).removeClass('aim-visible');
    $(btn).removeClass('aim-is-loading')
        .prop('disabled', false)
        .find('.aim-btn-label')
        .text('Simpan Data');
    if (state === 'success') {
        $(btn).addClass('aim-is-success');
        setTimeout(() =>
            $(btn).removeClass('aim-is-success'), 2200);
    }
}