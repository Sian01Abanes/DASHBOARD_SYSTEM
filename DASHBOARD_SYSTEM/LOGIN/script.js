// Handle login form submission
const loginForm = document.getElementById('loginForm');
if (loginForm) {
    loginForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(loginForm);
        formData.append('login', '1');
        fetch('login_register.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success && data.redirect) {
                window.location.href = data.redirect;
            } else {
                alert(data.message || 'Login failed');
            }
        })
        .catch(() => alert('Login error'));
    });
}

// Handle register form submission
const registerForm = document.getElementById('registerForm');
if (registerForm) {
    registerForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(registerForm);
        formData.append('register', '1');
        fetch('login_register.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success && data.redirect) {
                // Clear form fields
                registerForm.reset();
                // Switch to login tab if present
                const loginCard = document.querySelector('.login-card');
                const registerCard = document.querySelector('.register-card');
                if (loginCard && registerCard) {
                    loginCard.classList.remove('d-none');
                    registerCard.classList.add('d-none');
                }
                alert('Registration successful! Please log in.');
            } else {
                alert(data.message || 'Registration failed');
            }
        })
        .catch(() => alert('Registration error'));
    });
}

