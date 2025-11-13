/**
 * Admin Panel JavaScript
 *
 * Custom JavaScript for admin panel functionality
 */

// Global Admin object
window.Admin = {
    // Initialize admin panel
    init: function() {
        this.initDataTables();
        this.initAlerts();
        this.initConfirmations();
        this.initSidebar();
        this.initCharts();
        this.initForms();
    },

    // Initialize DataTables
    initDataTables: function() {
        if (typeof $.fn.DataTable !== 'undefined') {
            $('.data-table').each(function() {
                const table = $(this);
                const options = {
                    pageLength: 25,
                    responsive: true,
                    order: [[0, "desc"]],
                    language: {
                        search: "Search:",
                        lengthMenu: "Show _MENU_ entries per page",
                        info: "Showing _START_ to _END_ of _TOTAL_ entries",
                        infoEmpty: "No entries found",
                        infoFiltered: "(filtered from _MAX_ total entries)",
                        paginate: {
                            first: "First",
                            last: "Last",
                            next: "Next",
                            previous: "Previous"
                        }
                    }
                };

                // Check for custom options in data attributes
                if (table.data('page-length')) {
                    options.pageLength = table.data('page-length');
                }
                if (table.data('order-column')) {
                    options.order = [[table.data('order-column'), table.data('order-dir') || 'desc']];
                }

                table.DataTable(options);
            });
        }
    },

    // Initialize alert auto-hide
    initAlerts: function() {
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow', function() {
                $(this).remove();
            });
        }, 5000);

        // Manual close button
        $(document).on('click', '.alert .btn-close', function() {
            $(this).closest('.alert').fadeOut('fast', function() {
                $(this).remove();
            });
        });
    },

    // Initialize confirmation dialogs
    initConfirmations: function() {
        $(document).on('click', '.delete-btn, .confirm-btn', function(e) {
            const btn = $(this);
            const message = btn.data('confirm-message') || 'Are you sure you want to perform this action?';
            const title = btn.data('confirm-title') || 'Confirm Action';

            if (!confirm(message)) {
                e.preventDefault();
                return false;
            }
        });
    },

    // Initialize sidebar toggle
    initSidebar: function() {
        // Toggle sidebar on mobile
        $('#sidebarToggleMobile').on('click', function() {
            $('#sidebar').toggleClass('show');
            $('body').toggleClass('sidebar-open');
        });

        // Toggle sidebar collapse on desktop
        $('#sidebarCollapse').on('click', function() {
            const sidebar = $('#sidebar');
            const icon = $(this).find('i');
            const isCollapsed = sidebar.hasClass('collapsed');

            sidebar.toggleClass('collapsed');
            localStorage.setItem('sidebarCollapsed', !isCollapsed);

            // Update toggle button icon
            if (sidebar.hasClass('collapsed')) {
                icon.removeClass('fa-angle-left').addClass('fa-angle-right');
            } else {
                icon.removeClass('fa-angle-right').addClass('fa-angle-left');
            }
        });

        // Restore sidebar state from localStorage
        const sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        if (sidebarCollapsed) {
            $('#sidebar').addClass('collapsed');
            $('#sidebarCollapse i').removeClass('fa-angle-left').addClass('fa-angle-right');
        }

        // Close sidebar when clicking outside on mobile
        $(document).on('click', function(e) {
            if ($(window).width() < 768) {
                if (!$(e.target).closest('#sidebar, #sidebarToggleMobile').length) {
                    $('#sidebar').removeClass('show');
                    $('body').removeClass('sidebar-open');
                }
            }
        });

        // Highlight active menu item
        const currentPath = window.location.pathname;
        $('#sidebar .nav-link').each(function() {
            const link = $(this);
            const href = link.attr('href');

            if (href && currentPath.includes(href)) {
                link.addClass('active');
                // Expand parent if it's a dropdown
                link.closest('.collapse').addClass('show');
                link.closest('.nav-item').find('.nav-link[data-bs-toggle="collapse"]').attr('aria-expanded', 'true');
            }
        });

        // Handle submenu animations
        $('#sidebar .dropdown-toggle').on('click', function(e) {
            e.preventDefault();
            const submenu = $($(this).attr('data-bs-target'));

            // Close other submenus
            $('#sidebar .submenu').not(submenu).collapse('hide');

            // Toggle current submenu
            submenu.collapse('toggle');
        });

        // Smooth submenu animations
        $('#sidebar .submenu').on('show.bs.collapse', function() {
            $(this).prev('.dropdown-toggle').addClass('submenu-open');
        }).on('hide.bs.collapse', function() {
            $(this).prev('.dropdown-toggle').removeClass('submenu-open');
        });
    },

    // Initialize charts
    initCharts: function() {
        if (typeof Chart !== 'undefined') {
            // Initialize any chart canvases
            $('canvas.chart-canvas').each(function() {
                const canvas = $(this);
                const chartType = canvas.data('chart-type') || 'line';
                const chartData = canvas.data('chart-data');
                const chartOptions = canvas.data('chart-options') || {};

                if (chartData) {
                    new Chart(canvas[0].getContext('2d'), {
                        type: chartType,
                        data: chartData,
                        options: chartOptions
                    });
                }
            });
        }
    },

    // Initialize forms
    initForms: function() {
        // Auto-submit search forms
        $('.auto-submit').on('change', function() {
            $(this).closest('form').submit();
        });

        // Initialize select2 if available
        if (typeof $.fn.select2 !== 'undefined') {
            $('.select2').select2({
                theme: 'bootstrap-5',
                width: '100%'
            });
        }

        // Initialize datepickers if available
        if (typeof $.fn.datepicker !== 'undefined') {
            $('.datepicker').datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                todayHighlight: true
            });
        }

        // Initialize global search
        this.initGlobalSearch();

        // Form validation
        $('form[data-validate="true"]').on('submit', function(e) {
            const form = $(this);
            const isValid = Admin.validateForm(form);

            if (!isValid) {
                e.preventDefault();
                return false;
            }

            // Show loading state
            const submitBtn = form.find('button[type="submit"], input[type="submit"]');
            if (submitBtn.length) {
                submitBtn.prop('disabled', true);
                submitBtn.data('original-text', submitBtn.html());
                submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Processing...');
            }
        });
    },

    // Initialize global search
    initGlobalSearch: function() {
        const searchInput = $('#globalSearch');
        const clearButton = $('#clearSearch');
        const resultsContainer = $('.search-results-container');
        const resultsList = $('#searchResultsList');
        const searchFooter = $('#searchFooter');
        let searchTimeout;

        // Search input handler
        searchInput.on('input', function() {
            const query = $(this).val().trim();
            clearTimeout(searchTimeout);

            if (query.length < 2) {
                resultsContainer.hide();
                return;
            }

            searchTimeout = setTimeout(function() {
                Admin.performSearch(query);
            }, 300); // Debounce search
        });

        // Clear search
        clearButton.on('click', function() {
            searchInput.val('');
            resultsContainer.hide();
        });

        // Hide results when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.input-group, .search-results-container').length) {
                resultsContainer.hide();
            }
        });

        // Handle keyboard navigation
        searchInput.on('keydown', function(e) {
            if (e.key === 'Escape') {
                resultsContainer.hide();
                searchInput.blur();
            }
        });
    },

    // Perform search
    performSearch: function(query) {
        const resultsContainer = $('.search-results-container');
        const resultsList = $('#searchResultsList');
        const searchFooter = $('#searchFooter');

        $.ajax({
            url: '/admin/search',
            method: 'GET',
            data: { q: query, limit: 8 },
            dataType: 'json',
            success: function(data) {
                if (data.results && data.results.length > 0) {
                    Admin.displaySearchResults(data.results);
                    resultsContainer.show();
                } else {
                    Admin.displayNoResults();
                    resultsContainer.show();
                }
            },
            error: function() {
                Admin.displaySearchError();
                resultsContainer.show();
            }
        });
    },

    // Display search results
    displaySearchResults: function(results) {
        const resultsList = $('#searchResultsList');
        const searchFooter = $('#searchFooter');

        let html = '';

        results.forEach(function(result) {
            const iconClass = Admin.getIconClass(result.type);
            const url = Admin.getResultUrl(result.type, result.id);

            html += `
                <a href="${url}" class="list-group-item list-group-item-action d-flex align-items-center">
                    <i class="fas fa-${iconClass} me-3 text-primary"></i>
                    <div class="flex-grow-1">
                        <div class="fw-bold">${Admin.escapeHtml(result.name)}</div>
                        <small class="text-muted">${Admin.escapeHtml(result.identifier)}
                            ${result.class_name ? ' - ' + Admin.escapeHtml(result.class_name) : ''}</small>
                    </div>
                    <small class="text-muted">${result.type}</small>
                </a>
            `;
        });

        resultsList.html(html);
        searchFooter.show();
    },

    // Display no results
    displayNoResults: function() {
        const resultsList = $('#searchResultsList');
        const searchFooter = $('#searchFooter');

        resultsList.html(`
            <div class="list-group-item text-center text-muted">
                <i class="fas fa-search me-2"></i>
                No results found
            </div>
        `);
        searchFooter.hide();
    },

    // Display search error
    displaySearchError: function() {
        const resultsList = $('#searchResultsList');
        const searchFooter = $('#searchFooter');

        resultsList.html(`
            <div class="list-group-item text-center text-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Search failed. Please try again.
            </div>
        `);
        searchFooter.hide();
    },

    // Get icon class for result type
    getIconClass: function(type) {
        const icons = {
            'student': 'user-graduate',
            'teacher': 'chalkboard-teacher',
            'class': 'school'
        };
        return icons[type] || 'search';
    },

    // Get URL for result type
    getResultUrl: function(type, id) {
        const urls = {
            'student': `/admin/students/${id}`,
            'teacher': `/admin/teachers`,
            'class': `/admin/classes`
        };
        return urls[type] || '#';
    },

    // Escape HTML
    escapeHtml: function(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    },

    // Form validation
    validateForm: function(form) {
        let isValid = true;
        const errors = [];

        // Clear previous errors
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').remove();

        // Validate required fields
        form.find('[required]').each(function() {
            const field = $(this);
            if (!field.val() || field.val().trim() === '') {
                Admin.showFieldError(field, 'This field is required');
                isValid = false;
            }
        });

        // Validate email fields
        form.find('input[type="email"]').each(function() {
            const field = $(this);
            const email = field.val();
            if (email && !Admin.isValidEmail(email)) {
                Admin.showFieldError(field, 'Please enter a valid email address');
                isValid = false;
            }
        });

        // Validate numeric fields
        form.find('.numeric-only').each(function() {
            const field = $(this);
            const value = field.val();
            if (value && !/^\d+$/.test(value)) {
                Admin.showFieldError(field, 'Please enter a valid number');
                isValid = false;
            }
        });

        // Custom validations
        form.find('[data-validate]').each(function() {
            const field = $(this);
            const rule = field.data('validate');
            const value = field.val();

            switch (rule) {
                case 'min-length':
                    const minLength = field.data('min-length') || 1;
                    if (value.length < minLength) {
                        Admin.showFieldError(field, `Minimum ${minLength} characters required`);
                        isValid = false;
                    }
                    break;
                case 'max-length':
                    const maxLength = field.data('max-length') || 255;
                    if (value.length > maxLength) {
                        Admin.showFieldError(field, `Maximum ${maxLength} characters allowed`);
                        isValid = false;
                    }
                    break;
            }
        });

        return isValid;
    },

    // Show field error
    showFieldError: function(field, message) {
        field.addClass('is-invalid');
        const feedback = $('<div class="invalid-feedback">' + message + '</div>');
        field.after(feedback);
        field.focus();
    },

    // Email validation
    isValidEmail: function(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    },

    // AJAX helpers
    ajax: function(options) {
        const defaults = {
            type: 'GET',
            dataType: 'json',
            headers: {
                'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content') || ''
            },
            beforeSend: function() {
                // Show loading indicator
                if (options.showLoader !== false) {
                    Admin.showLoader();
                }
            },
            complete: function() {
                // Hide loading indicator
                if (options.showLoader !== false) {
                    Admin.hideLoader();
                }
            },
            success: function(data) {
                if (data.success) {
                    if (options.successMessage) {
                        Admin.showMessage('success', options.successMessage);
                    }
                } else {
                    Admin.showMessage('error', data.message || 'An error occurred');
                }
            },
            error: function(xhr, status, error) {
                let message = 'An error occurred while processing your request';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                Admin.showMessage('error', message);
            }
        };

        return $.ajax($.extend({}, defaults, options));
    },

    // Show loading indicator
    showLoader: function() {
        if (!$('#loading-overlay').length) {
            $('body').append('<div id="loading-overlay" class="position-fixed top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center" style="background: rgba(0,0,0,0.5); z-index: 9999;"><div class="spinner-border text-light" role="status"><span class="visually-hidden">Loading...</span></div></div>');
        }
        $('#loading-overlay').show();
    },

    // Hide loading indicator
    hideLoader: function() {
        $('#loading-overlay').fadeOut(function() {
            $(this).remove();
        });
    },

    // Show message
    showMessage: function(type, message) {
        const alertClass = type === 'error' ? 'alert-danger' : 'alert-' + type;
        const alert = $('<div class="alert ' + alertClass + ' alert-dismissible fade show" role="alert">' + message + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');

        // Remove existing alerts
        $('.alert').remove();

        // Add new alert
        $('main').prepend(alert);

        // Auto-hide after 5 seconds
        setTimeout(function() {
            alert.fadeOut(function() {
                $(this).remove();
            });
        }, 5000);
    },

    // Utility functions
    formatCurrency: function(amount, currency = '₹') {
        return currency + parseFloat(amount).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    },

    formatDate: function(date, format = 'DD/MM/YYYY') {
        const d = new Date(date);
        if (isNaN(d.getTime())) return date;

        const day = String(d.getDate()).padStart(2, '0');
        const month = String(d.getMonth() + 1).padStart(2, '0');
        const year = d.getFullYear();

        return format.replace('DD', day).replace('MM', month).replace('YYYY', year);
    },

    // Export functions
    exportToCSV: function(tableId, filename) {
        const table = document.getElementById(tableId);
        if (!table) return;

        let csv = [];
        const rows = table.querySelectorAll('tr');

        for (let i = 0; i < rows.length; i++) {
            const row = [];
            const cols = rows[i].querySelectorAll('td, th');

            for (let j = 0; j < cols.length; j++) {
                row.push('"' + cols[j].innerText.replace(/"/g, '""') + '"');
            }

            csv.push(row.join(','));
        }

        const csvContent = csv.join('\n');
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');

        if (link.download !== undefined) {
            const url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', filename || 'export.csv');
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    },

    exportToPDF: function(elementId, filename) {
        if (typeof html2pdf !== 'undefined') {
            const element = document.getElementById(elementId);
            if (element) {
                html2pdf(element, {
                    filename: filename || 'export.pdf',
                    html2canvas: { scale: 2 },
                    jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
                });
            }
        } else {
            Admin.showMessage('error', 'PDF export library not loaded');
        }
    }
};

// Initialize when document is ready
$(document).ready(function() {
    Admin.init();
});

// Export for global access
window.AdminJS = Admin;