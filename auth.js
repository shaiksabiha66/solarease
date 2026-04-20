document.addEventListener('DOMContentLoaded', () => {
    // Login Form
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            const errorDiv = document.getElementById('loginError');
            
            const users = JSON.parse(localStorage.getItem('solarEaseUsers') || '[]');
            const user = users.find(u => u.email === email && u.password === password);
            
            if (user) {
                localStorage.setItem('solarEaseUser', JSON.stringify({ name: user.name, email: user.email }));
                window.location.href = '../dashboard/dashboard.html';
            } else {
                errorDiv.textContent = 'Invalid email or password. Please try again.';
            }
        });
    }
    
    // Signup Form
    const signupForm = document.getElementById('signupForm');
    if (signupForm) {
        signupForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const name = document.getElementById('signupName').value;
            const email = document.getElementById('signupEmail').value;
            const password = document.getElementById('signupPassword').value;
            const confirm = document.getElementById('signupConfirm').value;
            const errorDiv = document.getElementById('signupError');
            
            if (password !== confirm) {
                errorDiv.textContent = 'Passwords do not match.';
                return;
            }
            
            if (password.length < 6) {
                errorDiv.textContent = 'Password must be at least 6 characters.';
                return;
            }
            
            const users = JSON.parse(localStorage.getItem('solarEaseUsers') || '[]');
            
            if (users.find(u => u.email === email)) {
                errorDiv.textContent = 'Email already registered. Please login.';
                return;
            }
            
            users.push({ name, email, password });
            localStorage.setItem('solarEaseUsers', JSON.stringify(users));
            localStorage.setItem('solarEaseUser', JSON.stringify({ name, email }));
            
            window.location.href = '../dashboard/dashboard.html';
        });
    }
});