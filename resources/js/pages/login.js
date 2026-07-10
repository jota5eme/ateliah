const togglePassword = document.getElementById('toggle-password');
const passwordInput = document.getElementById('password');
const toggleIcon = document.getElementById('toggle-password-icon');
togglePassword.addEventListener('click', function () {
    const isPassword = passwordInput.type === 'password';
    passwordInput.type = isPassword ? 'text' : 'password';
    toggleIcon.classList.toggle('fa-eye');
    toggleIcon.classList.toggle('fa-eye-slash');
});
