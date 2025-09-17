// Voter Dashboard Scripts
document.addEventListener('DOMContentLoaded', function() {
    // Enable Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Enable Bootstrap popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Toggle sidebar on mobile
    const sidebarToggle = document.body.querySelector('#sidebarToggle');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function(e) {
            e.preventDefault();
            document.body.classList.toggle('sidebar-toggled');
            document.querySelector('.sidebar').classList.toggle('toggled');
            
            if (document.querySelector('.sidebar').classList.contains('toggled')) {
                document.querySelector('.sidebar .collapse').classList.remove('show');
            }
            
            // Save sidebar state in localStorage
            if (window.innerWidth < 768) {
                const isToggled = document.body.classList.contains('sidebar-toggled');
                localStorage.setItem('sb|sidebar-toggle', isToggled);
            }
        });
    }

    // Close any open menu accordions when window is resized below 768px
    window.addEventListener('resize', function() {
        if (window.innerWidth < 768) {
            const sidebar = document.querySelector('.sidebar');
            if (sidebar && !sidebar.classList.contains('toggled')) {
                sidebar.classList.add('toggled');
            }
        } else {
            const sidebar = document.querySelector('.sidebar');
            if (sidebar && sidebar.classList.contains('toggled')) {
                sidebar.classList.remove('toggled');
            }
        }
    });

    // Prevent the content wrapper from scrolling when the fixed side navigation is hovered over
    const sidebar = document.querySelector('.sidebar');
    if (sidebar) {
        sidebar.addEventListener('mousewheel', function(e) {
            const delta = Math.max(-1, Math.min(1, (e.wheelDelta || -e.detail)));
            this.scrollTop += (delta * 40);
            e.preventDefault();
        });
    }

    // Flash message auto-dismiss
    const flashMessages = document.querySelectorAll('.alert-dismissible');
    flashMessages.forEach(function(alert) {
        setTimeout(function() {
            const alertInstance = bootstrap.Alert.getInstance(alert);
            if (alertInstance) {
                alertInstance.close();
            }
        }, 5000); // Auto-dismiss after 5 seconds
    });

    // Initialize charts if any
    initializeCharts();

    // Initialize form validation
    initializeFormValidation();
});

// Initialize charts
function initializeCharts() {
    // Area Chart Example
    const areaChart = document.getElementById('electionResultsChart');
    if (areaChart) {
        const ctx = areaChart.getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Votes',
                    data: [0, 10000, 5000, 15000, 10000, 20000],
                    backgroundColor: 'rgba(28, 200, 138, 0.1)',
                    borderColor: 'rgba(28, 200, 138, 1)',
                    pointBackgroundColor: 'rgba(28, 200, 138, 1)',
                    pointBorderColor: '#fff',
                    pointHoverBackgroundColor: '#fff',
                    pointHoverBorderColor: 'rgba(28, 200, 138, 1)',
                    pointHoverRadius: 5,
                    pointHoverBorderWidth: 2,
                    pointRadius: 3,
                    pointHitRadius: 10,
                    borderWidth: 2,
                    tension: 0.3
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            maxTicksLimit: 5
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // Pie Chart Example
    const pieChart = document.getElementById('voteDistributionChart');
    if (pieChart) {
        const ctx = pieChart.getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Direct', 'Social', 'Referral'],
                datasets: [{
                    data: [55, 30, 15],
                    backgroundColor: ['#1cc88a', '#36b9cc', '#f6c23e'],
                    hoverBackgroundColor: ['#17a673', '#2c9faf', '#dda20a'],
                    hoverBorderColor: 'rgba(234, 236, 244, 1)',
                }],
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                cutout: '70%',
            },
        });
    }
}

// Initialize form validation
function initializeFormValidation() {
    // Example: Password strength meter
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        const meter = document.getElementById('password-strength-meter');
        const text = document.getElementById('password-strength-text');
        
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            const strength = checkPasswordStrength(password);
            
            // Update the strength meter
            meter.value = strength.score;
            
            // Update the text indicator
            if (password.length === 0) {
                text.textContent = '';
                text.className = '';
            } else {
                text.textContent = strength.text;
                text.className = strength.className;
            }
        });
    }
    
    // Form validation for all forms with 'needs-validation' class
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            
            form.classList.add('was-validated');
        }, false);
    });
}

// Check password strength
function checkPasswordStrength(password) {
    let score = 0;
    let text = '';
    let className = '';
    
    // Check length
    if (password.length >= 8) score++;
    // Check for lowercase
    if (/[a-z]/.test(password)) score++;
    // Check for uppercase
    if (/[A-Z]/.test(password)) score++;
    // Check for numbers
    if (/[0-9]/.test(password)) score++;
    // Check for special characters
    if (/[^A-Za-z0-9]/.test(password)) score++;
    
    // Set text and class based on score
    if (password.length === 0) {
        text = '';
        className = '';
    } else if (score <= 2) {
        text = 'Weak';
        className = 'text-danger';
    } else if (score <= 4) {
        text = 'Moderate';
        className = 'text-warning';
    } else {
        text = 'Strong';
        className = 'text-success';
    }
    
    return {
        score: score,
        text: text,
        className: className
    };
}

// Toggle password visibility
function togglePasswordVisibility(inputId, iconId) {
    const passwordInput = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Format date to local string
function formatDate(dateString) {
    const options = { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    };
    return new Date(dateString).toLocaleDateString(undefined, options);
}

// Copy to clipboard
function copyToClipboard(text, button) {
    navigator.clipboard.writeText(text).then(function() {
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-check"></i> Copied!';
        setTimeout(function() {
            button.innerHTML = originalText;
        }, 2000);
    }).catch(function(err) {
        console.error('Could not copy text: ', err);
    });
}
