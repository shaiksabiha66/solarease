// Load header and footer components
document.addEventListener('DOMContentLoaded', () => {
    loadComponent('components/header.html', 'header-placeholder', setupHeader);
    loadComponent('components/footer.html', 'footer-placeholder');
    
    // Highlight current page in navigation
    highlightCurrentPage();
});

function loadComponent(url, elementId, callback) {
    fetch(url)
        .then(response => response.text())
        .then(data => {
            document.getElementById(elementId).innerHTML = data;
            if (callback) callback();
        })
        .catch(error => console.error('Error loading component:', error));
}

function setupHeader() {
    highlightCurrentPage();
    checkAuthStatus();
}

function highlightCurrentPage() {
    const currentPage = window.location.pathname.split('/').pop() || 'index.html';
    const navLinks = document.querySelectorAll('.nav-links a');
    
    navLinks.forEach(link => {
        const linkPage = link.getAttribute('href');
        if (linkPage === currentPage) {
            link.classList.add('active');
        }
    });
}

function checkAuthStatus() {
    const user = localStorage.getItem('solarEaseUser');
    const authButtons = document.querySelector('.auth-buttons');
    
    if (authButtons) {
        if (user) {
            authButtons.innerHTML = `<a href="dashboard/dashboard.html" class="btn btn-outline">Dashboard</a>
                                     <a href="#" id="logoutNavBtn" class="btn btn-outline">Logout</a>`;
            const logoutBtn = document.getElementById('logoutNavBtn');
            if (logoutBtn) {
                logoutBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    localStorage.removeItem('solarEaseUser');
                    window.location.href = 'index.html';
                });
            }
        } else {
            authButtons.innerHTML = `<a href="auth/login.html" class="btn btn-outline">Login</a>
                                     <a href="auth/signup.html" class="btn btn-primary">Sign Up</a>`;
        }
    }
}

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});