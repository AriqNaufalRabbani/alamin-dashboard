import './bootstrap';

// Toggle password visibility
const togglePw = document.getElementById('togglePw');
const pwInput = document.getElementById('password');
const eyeIcon = document.getElementById('eyeIcon');
const eyeOnSVG = `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
const eyeOffSVG =
    `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>`;

togglePw.addEventListener('click', () => {
    const show = pwInput.type === 'password';
    pwInput.type = show ? 'text' : 'password';
    eyeIcon.innerHTML = show ? eyeOffSVG : eyeOnSVG;
});

// Form submit demo
// const form = document.getElementById('loginForm');
// const btn = document.getElementById('loginBtn');
// const alertBox = document.getElementById('alertBox');
// const alertMsg = document.getElementById('alertMsg');

// form.addEventListener('submit', async (e) => {
//     e.preventDefault();
//     alertBox.style.display = 'none';

//     const user = document.getElementById('username').value.trim();
//     const pass = document.getElementById('password').value;

//     if (!user || !pass) {
//         alertBox.style.display = 'flex';
//         alertMsg.textContent = 'Username dan password wajib diisi.';
//         return;
//     }

//     btn.classList.add('loading');
//     btn.disabled = true;

//     // Simulate API call
//     await new Promise(r => setTimeout(r, 1800));
//     btn.classList.remove('loading');
//     btn.disabled = false;

//     // Demo: accept "admin" / "password"
//     if (user === 'admin' && pass === 'password') {
//         btn.style.background = 'linear-gradient(135deg,#10b981,#059669)';
//         btn.querySelector('.btn-text').textContent = '✓ Berhasil Masuk';
//     } else {
//         alertBox.style.display = 'flex';
//         alertMsg.textContent = 'Username atau password salah. Coba: admin / password';
//     }
// });

$(document).ready(function () {

    $('#loginForm').on('submit', function (e) {
        e.preventDefault();

        const user = $('#username').val().trim();
        const pass = $('#password').val();

        $('#alertBox').hide();

        if (!user || !pass) {
            $('#alertMsg').text('Username dan password wajib diisi.');
            $('#alertBox').css('display', 'flex');
            return;
        }

        $('#loginBtn').addClass('loading').prop('disabled', true);

        $.ajax({
            url: "/login/process",
            type: "POST",
            data: {
                username: user,
                password: pass,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                window.location.href = response.redirect;
            },
            error: function (xhr) {
                $('#loginBtn').removeClass('loading').prop('disabled', false);

                let message = "Username atau password salah.";

                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }

                $('#alertMsg').text(message);
                $('#alertBox').css('display', 'flex');
            }
        });
    });

});