document.addEventListener('DOMContentLoaded', () => {
    const contactForm = document.getElementById('contactForm');
    
    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            const name = document.getElementById('contactName')?.value;
            const email = document.getElementById('contactEmail')?.value;
            const message = document.getElementById('contactMessage')?.value;
            const interest = document.getElementById('contactInterest')?.value;
            
            if (name && email && message) {
                // Here you would normally send to a server
                console.log('Form submitted:', { name, email, message, interest });
                
                const formMessage = document.getElementById('formMessage');
                if (formMessage) {
                    formMessage.innerHTML = '<p style="color: green;">Thank you! A solar specialist will contact you within 24 hours.</p>';
                    contactForm.reset();
                    
                    setTimeout(() => {
                        formMessage.innerHTML = '';
                    }, 5000);
                }
            } else {
                alert('Please fill in all required fields.');
            }
        });
    }
});