// パスワードの表示・非表示切り替え

const password = document.getElementById('password');
const passwordToggle = document.getElementById('password-toggle');

passwordToggle.addEventListener('click', function () {

    if (password.type === 'password') {

        // パスワードを表示
        password.type = 'text';

        passwordToggle.classList.add('is-visible');

        passwordToggle.setAttribute(
            'aria-label',
            'パスワードを非表示'
        );

    } else {

        // パスワードを非表示
        password.type = 'password';

        passwordToggle.classList.remove('is-visible');

        passwordToggle.setAttribute(
            'aria-label',
            'パスワードを表示'
        );

    }

});