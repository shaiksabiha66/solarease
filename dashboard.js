document.addEventListener('DOMContentLoaded', () => {
    const user = JSON.parse(localStorage.getItem('solarEaseUser'));
    
    if (!user) {
        window.location.href = '../auth/login.html';
        return;
    }
    
    const userNameSpan = document.getElementById('userName');
    if (userNameSpan) {
        userNameSpan.textContent = user.name.split(' ')[0];
    }
    
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', (e) => {
            e.preventDefault();
            localStorage.removeItem('solarEaseUser');
            window.location.href = '../index.html';
        });
    }
});