// =====================================
// Speedotech - Professional UI Enhancements
// =====================================

console.log('🚗 Speedotech Professional UI System Loaded');

// ================ DOM Ready ================
document.addEventListener('DOMContentLoaded', function() {
    initializeAnimations();
    initializeInteractions();
    initializeTableEnhancements();
});

// ================ Animations ================
function initializeAnimations() {
    // Fade in elements on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animation = 'fadeIn 0.6s ease-out forwards';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observe all cards and tables
    document.querySelectorAll('.card, .table').forEach(el => {
        if (!el.style.animation) {
            observer.observe(el);
        }
    });

    // Button ripple effect
    document.querySelectorAll('.btn').forEach(button => {
        button.addEventListener('click', createRipple);
    });

    // Smooth scroll behavior for links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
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
}

// Ripple effect for buttons
function createRipple(event) {
    const button = event.currentTarget;
    
    if (button.querySelector('.ripple')) {
        button.querySelector('.ripple').remove();
    }

    const ripple = document.createElement('span');
    ripple.classList.add('ripple');
    
    const rect = button.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    const x = event.clientX - rect.left - size / 2;
    const y = event.clientY - rect.top - size / 2;

    ripple.style.width = ripple.style.height = size + 'px';
    ripple.style.left = x + 'px';
    ripple.style.top = y + 'px';

    button.appendChild(ripple);

    setTimeout(() => {
        ripple.remove();
    }, 600);
}

// ================ Interactions ================
function initializeInteractions() {
    // Form input effects
    const formControls = document.querySelectorAll('.form-control, .form-select');
    
    formControls.forEach(control => {
        control.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
            this.style.boxShadow = '0 0 0 0.2rem rgba(220, 20, 60, 0.25)';
        });

        control.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
            if (!this.value) {
                this.style.boxShadow = 'none';
            }
        });
    });

    // Tooltip initialization (Bootstrap)
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));

    // Navbar active link highlighting
    const currentLocation = location.pathname;
    const navLinks = document.querySelectorAll('nav a, .nav-link, .sidebar a');
    
    navLinks.forEach(link => {
        if (link.getAttribute('href') === currentLocation) {
            link.classList.add('active');
        }
    });
}

// ================ Table Enhancements ================
function initializeTableEnhancements() {
    const tables = document.querySelectorAll('.table');
    
    tables.forEach(table => {
        // Add row hover effects
        const rows = table.querySelectorAll('tbody tr');
        
        rows.forEach((row, index) => {
            row.style.animation = `slideInUp 0.4s ease-out ${index * 0.05}s forwards`;
            row.style.opacity = '0';
            
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(5px)';
                this.style.backgroundColor = '#f5f5f5';
            });

            row.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
                this.style.backgroundColor = '';
            });
        });

        // Sortable columns (if data-sortable attribute exists)
        const headers = table.querySelectorAll('th[data-sortable]');
        headers.forEach(header => {
            header.style.cursor = 'pointer';
            header.addEventListener('click', function() {
                sortTable(table, Array.from(headers).indexOf(this));
            });
        });
    });
}

// Simple table sort function
function sortTable(table, column) {
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    
    rows.sort((a, b) => {
        const aValue = a.children[column].textContent.trim();
        const bValue = b.children[column].textContent.trim();
        
        if (!isNaN(aValue) && !isNaN(bValue)) {
            return aValue - bValue;
        }
        return aValue.localeCompare(bValue);
    });

    rows.forEach((row, index) => {
        row.style.animation = 'none';
        setTimeout(() => {
            row.style.animation = `slideInUp 0.3s ease-out ${index * 0.02}s forwards`;
        }, 10);
        tbody.appendChild(row);
    });
}

// ================ Utility Functions ================

// Show loading spinner
function showLoading(element) {
    element.innerHTML = '<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Loading...';
    element.disabled = true;
}

// Hide loading spinner
function hideLoading(element, text) {
    element.innerHTML = text;
    element.disabled = false;
}

// Toast notification
function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `alert alert-${type} position-fixed`;
    toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; animation: slideInDown 0.5s ease-out;';
    toast.textContent = message;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideInUp 0.5s ease-out';
        setTimeout(() => toast.remove(), 500);
    }, 3000);
}

// ================ Export Utility ================
function exportTableToCSV(filename = 'export.csv') {
    const table = document.querySelector('.table');
    if (!table) {
        showToast('No table found', 'warning');
        return;
    }

    let csv = [];
    
    // Get headers
    const headers = [];
    table.querySelectorAll('thead th').forEach(th => {
        headers.push(th.textContent.trim());
    });
    csv.push(headers.join(','));

    // Get rows
    table.querySelectorAll('tbody tr').forEach(tr => {
        const row = [];
        tr.querySelectorAll('td').forEach(td => {
            row.push('"' + td.textContent.trim().replace(/"/g, '""') + '"');
        });
        csv.push(row.join(','));
    });

    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = filename;
    link.click();

    showToast('Table exported to CSV', 'success');
}

// ================ Initialization Complete ================
console.log('✅ All enhancements initialized successfully');
