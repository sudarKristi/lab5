// Mobile Menu Toggle
const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.nav-menu');

hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('active');
    navMenu.classList.toggle('active');
    
    // Prevent body scroll when menu is open
    document.body.style.overflow = navMenu.classList.contains('active') ? 'hidden' : '';
});

// Close menu when clicking on links
document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', () => {
        hamburger.classList.remove('active');
        navMenu.classList.remove('active');
        document.body.style.overflow = '';
    });
});

// Close menu when clicking outside
document.addEventListener('click', (e) => {
    if (!e.target.closest('.nav-container') && navMenu.classList.contains('active')) {
        hamburger.classList.remove('active');
        navMenu.classList.remove('active');
        document.body.style.overflow = '';
    }
});

// Theme Switch
const themeSwitch = document.querySelector('.theme-switch');
const savedTheme = localStorage.getItem('theme') || 'light';

// Set initial theme
document.documentElement.setAttribute('data-theme', savedTheme);
themeSwitch.textContent = savedTheme === 'dark' ? '🌞' : '🌓';

themeSwitch.addEventListener('click', () => {
    const currentTheme = document.documentElement.getAttribute('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    
    document.documentElement.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    themeSwitch.textContent = newTheme === 'dark' ? '🌞' : '🌓';
});

// Form Validation Functions
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;

    inputs.forEach(input => {
        const errorElement = document.getElementById(input.id + 'Error');
        
        if (!input.value.trim()) {
            showError(errorElement, 'Это поле обязательно для заполнения');
            isValid = false;
        } else if (input.type === 'email' && !isValidEmail(input.value)) {
            showError(errorElement, 'Введите корректный email адрес');
            isValid = false;
        } else if (input.type === 'tel' && input.value && !isValidPhone(input.value)) {
            showError(errorElement, 'Введите телефон в формате +79991234567');
            isValid = false;
        } else if (input.id === 'password' && input.value.length < 6) {
            showError(errorElement, 'Пароль должен содержать минимум 6 символов');
            isValid = false;
        } else if (input.id === 'confirm_password' && input.value !== document.getElementById('password').value) {
            showError(errorElement, 'Пароли не совпадают');
            isValid = false;
        } else {
            clearError(errorElement);
        }
    });

    return isValid;
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function isValidPhone(phone) {
    const phoneRegex = /^\+7\d{10}$/;
    return phoneRegex.test(phone);
}

function showError(element, message) {
    if (element) {
        element.textContent = message;
        element.style.display = 'block';
    }
}

function clearError(element) {
    if (element) {
        element.textContent = '';
        element.style.display = 'none';
    }
}

// Phone input mask
document.getElementById('phone')?.addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.startsWith('7')) {
        value = '+' + value;
    } else if (value.startsWith('8')) {
        value = '+7' + value.substring(1);
    } else if (!value.startsWith('+')) {
        value = '+7' + value;
    }
    e.target.value = value.substring(0, 12);
});

// Real-time validation
document.querySelectorAll('input, textarea').forEach(input => {
    input.addEventListener('blur', function() {
        const errorElement = document.getElementById(this.id + 'Error');
        if (errorElement) {
            if (!this.value.trim() && this.hasAttribute('required')) {
                showError(errorElement, 'Это поле обязательно для заполнения');
            } else {
                clearError(errorElement);
            }
        }
    });
});

// Form submission handlers
document.getElementById('registerForm')?.addEventListener('submit', function(e) {
    if (!validateForm('registerForm')) {
        e.preventDefault();
    }
});

document.getElementById('loginForm')?.addEventListener('submit', function(e) {
    if (!validateForm('loginForm')) {
        e.preventDefault();
    }
});

document.getElementById('contactForm')?.addEventListener('submit', function(e) {
    if (!validateForm('contactForm')) {
        e.preventDefault();
    }
});

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Lazy loading for images
if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                imageObserver.unobserve(img);
            }
        });
    });

    document.querySelectorAll('img[data-src]').forEach(img => {
        imageObserver.observe(img);
    });
}

// Handle resize events
let resizeTimer;
window.addEventListener('resize', () => {
    document.body.classList.add('resize-animation-stopper');
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
        document.body.classList.remove('resize-animation-stopper');
    }, 400);
});

// Add CSS for resize handling
const style = document.createElement('style');
style.textContent = `
    .resize-animation-stopper * {
        animation: none !important;
        transition: none !important;
    }
`;
document.head.appendChild(style);

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    console.log('EventPro website loaded successfully');
    
    // Add loading state to forms
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.classList.add('loading');
                submitBtn.disabled = true;
            }
        });
    });
});

// Service worker registration for PWA (optional)
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js')
            .then(registration => {
                console.log('SW registered: ', registration);
            })
            .catch(registrationError => {
                console.log('SW registration failed: ', registrationError);
            });
    });
}