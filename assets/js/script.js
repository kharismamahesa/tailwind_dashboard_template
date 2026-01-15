// ========================================
// GENERAL FUNCTIONS - CRUD Operations
// Dapat digunakan untuk berbagai form
// ========================================

// Open Add Modal (Generic)
function openAddModal(modalId, formId, modalTitleId, actionFieldId, submitBtnId, modalTitle, passwordFieldId = null) {
    resetForm(formId, actionFieldId);
    document.getElementById(modalTitleId).textContent = modalTitle || 'Tambah Data Baru';
    document.getElementById(actionFieldId).value = 'tambah';
    document.getElementById(submitBtnId).innerHTML = '<i class="fas fa-save mr-2"></i>Simpan Data';
    
    if (passwordFieldId) {
        const passwordHelp = document.getElementById('passwordHelp');
        if (passwordHelp) passwordHelp.classList.add('hidden');
        const passwordField = document.getElementById(passwordFieldId);
        if (passwordField) passwordField.setAttribute('required', 'required');
    }
    
    document.getElementById(modalId).classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

// Close Modal (Generic)
function closeModal(modalId, formId, actionFieldId) {
    document.getElementById(modalId).classList.add('hidden');
    document.body.style.overflow = 'auto';
    resetForm(formId, actionFieldId);
}

// Reset Form (Generic)
function resetForm(formId, actionFieldId) {
    document.getElementById(formId).reset();
    const userIdField = document.getElementById('userId');
    if (userIdField) userIdField.value = '';
    if (actionFieldId) {
        document.getElementById(actionFieldId).value = 'tambah';
    }
}

// Show Alert (Generic)
function showAlert(type, message) {
    const alertContainer = document.getElementById('alertContainer');
    const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle';
    const bgColor = type === 'success' ? 'from-green-500 to-emerald-500' : 'from-red-500 to-pink-500';

    const alertDiv = document.createElement('div');
    alertDiv.className = `bg-gradient-to-r ${bgColor} text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-3 min-w-[300px] animate-slide-down`;
    alertDiv.innerHTML = `
        <i class="fas ${icon} text-2xl"></i>
        <span class="font-semibold">${message}</span>
    `;

    alertContainer.appendChild(alertDiv);

    setTimeout(function() {
        alertDiv.style.opacity = '0';
        alertDiv.style.transform = 'translateX(100%)';
        alertDiv.style.transition = 'all 0.5s ease';
        setTimeout(function() {
            alertDiv.remove();
        }, 500);
    }, 3500);
}

// ========================================
// MENU BAR FUNCTIONALITY
// ========================================

// Mobile Menu Toggle
function initializeMobileMenu() {
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Close mobile menu when clicking a link
        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });
    }
}

// Mobile Dropdown Toggle
function initializeMobileDropdown() {
    document.querySelectorAll('.mobile-dropdown-toggle').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const dropdown = e.target.closest('.mobile-dropdown');
            const menu = dropdown.querySelector('.mobile-dropdown-menu');
            const icon = dropdown.querySelector('.fa-chevron-down');

            // Close all other dropdowns
            document.querySelectorAll('.mobile-dropdown-menu').forEach(m => {
                if (m !== menu) {
                    m.classList.remove('active');
                }
            });

            document.querySelectorAll('.mobile-dropdown .fa-chevron-down').forEach(i => {
                if (i !== icon) {
                    i.style.transform = 'rotate(0deg)';
                }
            });

            // Toggle current dropdown
            menu.classList.toggle('active');
            if (menu.classList.contains('active')) {
                icon.style.transform = 'rotate(180deg)';
            } else {
                icon.style.transform = 'rotate(0deg)';
            }
        });
    });
}

// Sticky Navigation on Scroll
function initializeStickyNav() {
    window.addEventListener('scroll', () => {
        const nav = document.querySelector('.menu-bar');
        if (nav) {
            if (window.pageYOffset > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        }
    });
}

// Initialize all menu functions
function initializeMenuBar() {
    initializeMobileMenu();
    initializeMobileDropdown();
    initializeStickyNav();
}

// Auto-initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeMenuBar);
} else {
    initializeMenuBar();
}
