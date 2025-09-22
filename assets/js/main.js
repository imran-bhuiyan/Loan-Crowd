// Basic JavaScript for LoanCrowd - No external dependencies

// Mobile sidebar toggle
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    if (sidebar) {
        sidebar.classList.toggle('active');
    }
}

// Create basic bar charts (replaces Chart.js)
function createBarChart(containerId, data, label) {
    const container = document.getElementById(containerId);
    if (!container) return;
    
    const maxVal = Math.max(1, ...data);
    const chartBars = document.createElement('div');
    chartBars.className = 'chart-bars';
    
    const chartLabels = document.createElement('div');
    chartLabels.className = 'chart-labels';
    
    data.forEach((value, index) => {
        // Create bar
        const bar = document.createElement('div');
        bar.className = 'bar';
        bar.style.height = Math.round((value / maxVal) * 180) + 'px';
        bar.title = `${label}: ${value}`;
        chartBars.appendChild(bar);
        
        // Create label (last 6 months)
        const label = document.createElement('div');
        label.className = 'chart-label';
        const date = new Date();
        date.setMonth(date.getMonth() - (5 - index));
        label.textContent = date.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
        chartLabels.appendChild(label);
    });
    
    container.appendChild(chartBars);
    container.appendChild(chartLabels);
}

// Initialize mobile menu button if needed
function initMobileMenu() {
    if (window.innerWidth <= 768) {
        const existingBtn = document.querySelector('.mobile-menu-btn');
        if (!existingBtn) {
            const mobileBtn = document.createElement('button');
            mobileBtn.className = 'mobile-menu-btn';
            mobileBtn.innerHTML = '☰';
            mobileBtn.onclick = toggleSidebar;
            document.body.appendChild(mobileBtn);
        }
    }
}

// Form validation helpers
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePassword(password) {
    return password.length >= 8;
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initMobileMenu();
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            const sidebar = document.querySelector('.sidebar');
            if (sidebar) {
                sidebar.classList.remove('active');
            }
            const mobileBtn = document.querySelector('.mobile-menu-btn');
            if (mobileBtn) {
                mobileBtn.style.display = 'none';
            }
        } else {
            const mobileBtn = document.querySelector('.mobile-menu-btn');
            if (mobileBtn) {
                mobileBtn.style.display = 'block';
            }
        }
    });
});

// Export functions for use in PHP pages
window.LoanCrowd = {
    createBarChart: createBarChart,
    toggleSidebar: toggleSidebar,
    validateEmail: validateEmail,
    validatePassword: validatePassword
};
