// KidsCare Chart.js Demo Data & Initialize
// This file can be used for additional JavaScript functionality

document.addEventListener('DOMContentLoaded', function() {
    // Add smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // Initialize form validations
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            // Add custom validation if needed
            console.log('Form submitted:', this);
        });
    });

    // Add active link highlighting
    const currentPath = window.location.pathname;
    document.querySelectorAll('.nav-link').forEach(link => {
        if (link.getAttribute('href') === currentPath.split('/').pop()) {
            link.classList.add('active');
        }
    });
});

// Chart data helper
const chartColors = {
    primary: 'rgba(93, 173, 226, 0.8)',
    secondary: 'rgba(248, 180, 214, 0.8)',
    accent: 'rgba(255, 217, 61, 0.8)',
    success: 'rgba(169, 223, 191, 0.8)',
    danger: 'rgba(245, 183, 177, 0.8)'
};

// Utility functions
function formatCurrency(amount) {
    return '₹' + parseFloat(amount).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

function formatDate(date) {
    return new Date(date).toLocaleDateString('en-IN');
}
