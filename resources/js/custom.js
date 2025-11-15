/* ========================================
   resources/js/custom.js
   Custom JavaScript untuk E-Submission Platform
   ======================================== */

document.addEventListener('DOMContentLoaded', function() {
    
    // ========================================
    // 1. Auto-dismiss Alerts
    // ========================================
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000); // 5 seconds
    });

    // ========================================
    // 2. Confirm Delete Actions
    // ========================================
    const deleteButtons = document.querySelectorAll('[data-confirm-delete]');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const message = this.dataset.confirmDelete || 'Yakin ingin menghapus?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });

    // ========================================
    // 3. File Upload Preview
    // ========================================
    const fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(input => {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const fileName = file.name;
                const fileSize = formatFileSize(file.size);
                
                // Create preview element
                let preview = this.parentElement.querySelector('.file-preview');
                if (!preview) {
                    preview = document.createElement('div');
                    preview.className = 'file-preview alert alert-info mt-2';
                    this.parentElement.appendChild(preview);
                }
                
                preview.innerHTML = `
                    <i class="fas fa-file me-2"></i>
                    <strong>${fileName}</strong> (${fileSize})
                `;
            }
        });
    });

    // ========================================
    // 4. Form Validation Enhancement
    // ========================================
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // ========================================
    // 5. Search Debounce
    // ========================================
    const searchInputs = document.querySelectorAll('input[name="search"]');
    searchInputs.forEach(input => {
        let timeout;
        input.addEventListener('input', function() {
            clearTimeout(timeout);
            timeout = setTimeout(() => {
                // Auto-submit form after 500ms
                const form = this.closest('form');
                if (form) {
                    form.submit();
                }
            }, 500);
        });
    });

    // ========================================
    // 6. Tooltips Initialization
    // ========================================
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // ========================================
    // 7. Copy to Clipboard
    // ========================================
    const copyButtons = document.querySelectorAll('[data-copy]');
    copyButtons.forEach(button => {
        button.addEventListener('click', function() {
            const text = this.dataset.copy;
            navigator.clipboard.writeText(text).then(() => {
                showToast('Berhasil disalin!', 'success');
            });
        });
    });

    // ========================================
    // 8. Character Counter for Textareas
    // ========================================
    const textareas = document.querySelectorAll('textarea[maxlength]');
    textareas.forEach(textarea => {
        const maxLength = textarea.getAttribute('maxlength');
        const counter = document.createElement('small');
        counter.className = 'text-muted';
        textarea.parentElement.appendChild(counter);
        
        const updateCounter = () => {
            const remaining = maxLength - textarea.value.length;
            counter.textContent = `${remaining} karakter tersisa`;
        };
        
        textarea.addEventListener('input', updateCounter);
        updateCounter();
    });

    // ========================================
    // 9. Loading Spinner for Forms
    // ========================================
    const submitButtons = document.querySelectorAll('button[type="submit"]');
    submitButtons.forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('form');
            if (form && form.checkValidity()) {
                this.disabled = true;
                this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
            }
        });
    });

    // ========================================
    // 10. Deadline Countdown
    // ========================================
    const deadlineElements = document.querySelectorAll('[data-deadline]');
    deadlineElements.forEach(element => {
        const deadline = new Date(element.dataset.deadline);
        updateCountdown(element, deadline);
        setInterval(() => updateCountdown(element, deadline), 60000); // Update every minute
    });

    // ========================================
    // 11. Table Row Click (for mobile)
    // ========================================
    const clickableRows = document.querySelectorAll('tr[data-href]');
    clickableRows.forEach(row => {
        row.style.cursor = 'pointer';
        row.addEventListener('click', function(e) {
            if (e.target.tagName !== 'A' && e.target.tagName !== 'BUTTON') {
                window.location = this.dataset.href;
            }
        });
    });

    // ========================================
    // 12. Password Strength Indicator
    // ========================================
    const passwordInputs = document.querySelectorAll('input[type="password"][name="password"]');
    passwordInputs.forEach(input => {
        const indicator = document.createElement('div');
        indicator.className = 'password-strength mt-2';
        input.parentElement.appendChild(indicator);
        
        input.addEventListener('input', function() {
            const strength = calculatePasswordStrength(this.value);
            indicator.innerHTML = `
                <small class="text-${strength.color}">
                    Kekuatan: ${strength.text}
                </small>
                <div class="progress" style="height: 5px;">
                    <div class="progress-bar bg-${strength.color}" style="width: ${strength.percentage}%"></div>
                </div>
            `;
        });
    });

    // ========================================
    // 13. Auto-save Draft (for textareas)
    // ========================================
    const draftTextareas = document.querySelectorAll('textarea[data-draft]');
    draftTextareas.forEach(textarea => {
        const key = `draft_${textarea.dataset.draft}`;
        
        // Load saved draft
        const saved = localStorage.getItem(key);
        if (saved && !textarea.value) {
            textarea.value = saved;
            showToast('Draft dimuat', 'info');
        }
        
        // Auto-save every 10 seconds
        setInterval(() => {
            if (textarea.value) {
                localStorage.setItem(key, textarea.value);
            }
        }, 10000);
        
        // Clear draft on submit
        const form = textarea.closest('form');
        if (form) {
            form.addEventListener('submit', () => {
                localStorage.removeItem(key);
            });
        }
    });

});

// ========================================
// Helper Functions
// ========================================

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
}

function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `alert alert-${type} position-fixed top-0 end-0 m-3 fade show`;
    toast.style.zIndex = '9999';
    toast.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'} me-2"></i>
            ${message}
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    `;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 3000);
}

function updateCountdown(element, deadline) {
    const now = new Date();
    const diff = deadline - now;
    
    if (diff < 0) {
        element.innerHTML = '<span class="text-danger">Terlewat!</span>';
        return;
    }
    
    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
    const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    
    if (days > 0) {
        element.innerHTML = `<span class="text-info">${days} hari ${hours} jam lagi</span>`;
    } else {
        element.innerHTML = `<span class="text-warning">${hours} jam lagi</span>`;
    }
}

function calculatePasswordStrength(password) {
    let strength = 0;
    
    if (password.length >= 8) strength++;
    if (password.length >= 12) strength++;
    if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
    if (/\d/.test(password)) strength++;
    if (/[^a-zA-Z0-9]/.test(password)) strength++;
    
    const levels = [
        { text: 'Sangat Lemah', color: 'danger', percentage: 20 },
        { text: 'Lemah', color: 'warning', percentage: 40 },
        { text: 'Sedang', color: 'info', percentage: 60 },
        { text: 'Kuat', color: 'primary', percentage: 80 },
        { text: 'Sangat Kuat', color: 'success', percentage: 100 }
    ];
    
    return levels[Math.min(strength, 4)];
}

// ========================================
// Export Functions (for use in Blade)
// ========================================
window.showToast = showToast;
window.formatFileSize = formatFileSize;

// ========================================
// Print Function
// ========================================
function printPage() {
    window.print();
}

// ========================================
// Export Data to CSV
// ========================================
function exportTableToCSV(tableId, filename) {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    rows.forEach(row => {
        const cols = row.querySelectorAll('td, th');
        const rowData = Array.from(cols).map(col => col.innerText);
        csv.push(rowData.join(','));
    });
    
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename || 'export.csv';
    a.click();
}

window.exportTableToCSV = exportTableToCSV;

// ========================================
// Dark Mode Toggle (Optional)
// ========================================
function toggleDarkMode() {
    document.body.classList.toggle('dark-mode');
    const isDark = document.body.classList.contains('dark-mode');
    localStorage.setItem('darkMode', isDark);
}

// Load dark mode preference
if (localStorage.getItem('darkMode') === 'true') {
    document.body.classList.add('dark-mode');
}

window.toggleDarkMode = toggleDarkMode;