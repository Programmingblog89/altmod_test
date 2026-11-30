// public/js/admin.js

const BASE_URL = document.querySelector('meta[name="base-url"]')?.content || '';

$(document).ready(function() {
    initializeSidebar();
    initializeDataTables();
    autoHideAlerts();
});

// ========================================
// SIDEBAR FUNCTIONALITY
// ========================================

function initializeSidebar() {

    // Toggle sidebar (mobile)
    $('#sidebarToggle, #sidebarToggleDesktop').on('click', function() {
        $('#sidebar').toggleClass('show collapsed');
        $('#main-content').toggleClass('expanded');
    });

    // Submenu toggle
    $('.nav-item-header').on('click', function() {
        const group = $(this).parent('.nav-item-group');
        const icon = $(this).find('.fa-chevron-down');
        const title = $(this).find('span').first().text().trim();

        // Close other submenus (optional — keeps one open at a time)
        $('.nav-item-group').not(group).removeClass('active').find('.fa-chevron-down').removeClass('fa-rotate-180');

        // Toggle this one
        group.toggleClass('active');
        icon.toggleClass('fa-rotate-180');

        // Save open menu
        if (group.hasClass('active')) {
            localStorage.setItem('openMenu', title);
        } else {
            localStorage.removeItem('openMenu');
        }
    });

    // Close sidebar when clicking outside (on mobile)
    $(document).on('click', function(e) {
        if ($(window).width() < 992 && !$(e.target).closest('#sidebar, #sidebarToggle').length) {
            $('#sidebar').removeClass('show');
        }
    });

    // ------------------------------
    // Highlight active link + submenu
    // ------------------------------

    // Normalize current path
    const currentURL = window.location.href;

    $('.nav-submenu a').each(function() {
        const linkURL = this.href;

        // Match even with query params
        if (currentURL.startsWith(linkURL)) {
            // Highlight active submenu
            $(this).addClass('active');

            // Open its parent group
            const parentGroup = $(this).closest('.nav-item-group');
            parentGroup.addClass('active');
            parentGroup.find('.fa-chevron-down').addClass('fa-rotate-180');

            // Save in localStorage
            const title = parentGroup.find('.nav-item-header span').first().text().trim();
            localStorage.setItem('openMenu', title);
        }
    });

    // ------------------------------
    // Restore open menu from localStorage
    // ------------------------------
    const openMenu = localStorage.getItem('openMenu');
    if (openMenu) {
        $('.nav-item-header').each(function() {
            const title = $(this).find('span').first().text().trim();
            if (title === openMenu) {
                $(this).parent('.nav-item-group').addClass('active');
                $(this).find('.fa-chevron-down').addClass('fa-rotate-180');
            }
        });
    }

    // Highlight top-level nav-item (non-group links)
    $('.sidebar-nav > .nav-item').each(function() {
        const linkURL = this.href;
        if (currentURL.startsWith(linkURL)) {
            $(this).addClass('active');
        }
    });
}

// ========================================
// DATATABLES
// ========================================

function initializeDataTables() {
    if ($.fn.DataTable) {
        $('.data-table').DataTable({
            responsive: true,
            pageLength: 25,
            order: [[0, 'desc']]
        });
    }
}

// ========================================
// AUTO HIDE ALERTS
// ========================================

function autoHideAlerts() {
    setTimeout(function() {
        $('.alert').fadeOut('slow', function() {
            $(this).remove();
        });
    }, 5000);
}

// ========================================
// TOAST NOTIFICATIONS
// ========================================

function showToast(message, type = 'info', duration = 3000) {
    const bgColors = {
        'success': 'bg-success',
        'error': 'bg-danger',
        'info': 'bg-info',
        'warning': 'bg-warning'
    };
    
    const icons = {
        'success': 'fa-check-circle',
        'error': 'fa-exclamation-circle',
        'info': 'fa-info-circle',
        'warning': 'fa-exclamation-triangle'
    };
    
    const toast = `
        <div class="toast align-items-center text-white ${bgColors[type]} border-0 position-fixed bottom-0 end-0 m-3" 
             role="alert" style="z-index: 9999; min-width: 300px;">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas ${icons[type]} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;
    
    $('body').append(toast);
    const toastElement = $('.toast').last();
    const bsToast = new bootstrap.Toast(toastElement[0], { delay: duration });
    bsToast.show();
    
    toastElement.on('hidden.bs.toast', function() {
        $(this).remove();
    });
}

// ========================================
// CONFIRM DIALOG
// ========================================

function confirmDelete(message = 'Are you sure you want to delete this item?') {
    return confirm(message);
}

// ========================================
// LOADING OVERLAY
// ========================================

function showLoading() {
    const overlay = `
        <div class="loading-overlay">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `;
    $('body').append(overlay);
}

function hideLoading() {
    $('.loading-overlay').fadeOut(function() {
        $(this).remove();
    });
}

// ========================================
// FORM VALIDATION
// ========================================

function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;
    
    let isValid = true;
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            isValid = false;
            input.classList.add('is-invalid');
        } else {
            input.classList.remove('is-invalid');
        }
    });
    
    return isValid;
}

// ========================================
// IMAGE PREVIEW
// ========================================

function previewImage(input, previewId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            $(previewId).attr('src', e.target.result).show();
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// ========================================
// EXPORT FUNCTIONS
// ========================================

window.showToast = showToast;
window.confirmDelete = confirmDelete;
window.showLoading = showLoading;
window.hideLoading = hideLoading;
window.validateForm = validateForm;
window.previewImage = previewImage;