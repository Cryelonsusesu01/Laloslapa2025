// Seller Panel JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Sidebar Toggle
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sellerSidebar');
    const mainContent = document.querySelector('.main-content');

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');

            // Store sidebar state in localStorage
            const isCollapsed = sidebar.classList.contains('collapsed');
            localStorage.setItem('sellerSidebarCollapsed', isCollapsed);
        });
    }

    // Restore sidebar state on page load
    const sidebarCollapsed = localStorage.getItem('sellerSidebarCollapsed') === 'true';
    if (sidebarCollapsed) {
        sidebar.classList.add('collapsed');
        mainContent.classList.add('expanded');
    }

    // Submenu Toggle
    const submenuToggles = document.querySelectorAll('.has-submenu');
    submenuToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            const submenu = this.nextElementSibling;
            const icon = this.querySelector('.submenu-icon');

            if (submenu.classList.contains('show')) {
                submenu.classList.remove('show');
                icon.style.transform = 'rotate(0deg)';
            } else {
                // Close other submenus
                document.querySelectorAll('.submenu.show').forEach(openSubmenu => {
                    if (openSubmenu !== submenu) {
                        openSubmenu.classList.remove('show');
                        openSubmenu.previousElementSibling.querySelector('.submenu-icon').style.transform = 'rotate(0deg)';
                    }
                });

                submenu.classList.add('show');
                icon.style.transform = 'rotate(180deg)';
            }
        });
    });

    // Auto-expand active submenu
    const activeSubmenu = document.querySelector('.submenu .active');
    if (activeSubmenu) {
        const parentMenu = activeSubmenu.closest('.submenu');
        const toggle = parentMenu.previousElementSibling;
        const icon = toggle.querySelector('.submenu-icon');

        parentMenu.classList.add('show');
        icon.style.transform = 'rotate(180deg)';
    }

    // Status Update with AJAX
    const statusButtons = document.querySelectorAll('.status-update-btn');
    statusButtons.forEach(button => {
        button.addEventListener('click', function() {
            const orderId = this.dataset.orderId;
            const newStatus = this.dataset.status;
            const row = this.closest('tr');

            if (confirm(`Are you sure you want to change the order status to ${newStatus}?`)) {
                fetch(`/seller/orders/${orderId}/status`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ status: newStatus })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update status badge
                        const statusBadge = row.querySelector('.status-badge');
                        statusBadge.className = `badge bg-${getStatusColor(newStatus)}`;
                        statusBadge.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);

                        // Show success message
                        showAlert('Status updated successfully!', 'success');
                    } else {
                        showAlert('Failed to update status.', 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('An error occurred while updating status.', 'danger');
                });
            }
        });
    });

    // Product Status Toggle
    const productStatusToggles = document.querySelectorAll('.product-status-toggle');
    productStatusToggles.forEach(toggle => {
        toggle.addEventListener('change', function() {
            const productId = this.dataset.productId;
            const isActive = this.checked;

            fetch(`/seller/products/${productId}/status`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ status: isActive })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert(`Product ${isActive ? 'activated' : 'deactivated'} successfully!`, 'success');
                } else {
                    showAlert('Failed to update product status.', 'danger');
                    this.checked = !isActive; // Revert checkbox
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('An error occurred while updating product status.', 'danger');
                this.checked = !isActive; // Revert checkbox
            });
        });
    });

    // Delete Confirmation
    const deleteButtons = document.querySelectorAll('.delete-btn');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const itemName = this.dataset.itemName || 'item';
            if (!confirm(`Are you sure you want to delete this ${itemName}? This action cannot be undone.`)) {
                e.preventDefault();
            }
        });
    });

    // Image Upload Preview
    const imageInputs = document.querySelectorAll('.image-upload');
    imageInputs.forEach(input => {
        input.addEventListener('change', function() {
            const preview = document.getElementById(this.dataset.preview);
            if (preview && this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });

    // Auto-generate SKU
    const generateSkuBtn = document.getElementById('generate-sku-btn');
    if (generateSkuBtn) {
        generateSkuBtn.addEventListener('click', function() {
            fetch('/seller/products/generate-sku', {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('sku').value = data.sku;
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('Failed to generate SKU.', 'danger');
            });
        });
    }

    // Form Validation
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

    // DataTables Initialization (if using DataTables)
    if (typeof $.fn.DataTable !== 'undefined') {
        $('.data-table').DataTable({
            responsive: true,
            pageLength: 25,
            language: {
                search: "Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                }
            }
        });
    }

    // Chart.js Initialization (if using Chart.js)
    if (typeof Chart !== 'undefined') {
        // Sales Chart
        const salesChartCanvas = document.getElementById('salesChart');
        if (salesChartCanvas) {
            const ctx = salesChartCanvas.getContext('2d');
            // Chart initialization is handled in the blade template
        }
    }
});

// Utility Functions
function getStatusColor(status) {
    const colors = {
        'pending': 'warning',
        'confirmed': 'info',
        'processing': 'primary',
        'shipped': 'secondary',
        'delivered': 'success',
        'cancelled': 'danger'
    };
    return colors[status] || 'secondary';
}

function showAlert(message, type = 'info') {
    // Create alert element
    const alert = document.createElement('div');
    alert.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    alert.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    alert.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    // Append to body
    document.body.appendChild(alert);

    // Auto remove after 5 seconds
    setTimeout(() => {
        if (alert.parentNode) {
            alert.remove();
        }
    }, 5000);
}

// Mobile Sidebar Toggle
function toggleMobileSidebar() {
    const sidebar = document.getElementById('sellerSidebar');
    sidebar.classList.toggle('show');
}

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(e) {
    const sidebar = document.getElementById('sellerSidebar');
    const toggle = document.getElementById('sidebarToggle');

    if (window.innerWidth <= 768) {
        if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
            sidebar.classList.remove('show');
        }
    }
});

// Window resize handler
window.addEventListener('resize', function() {
    const sidebar = document.getElementById('sellerSidebar');
    const mainContent = document.querySelector('.main-content');

    if (window.innerWidth > 768) {
        sidebar.classList.remove('show');
    } else {
        const isCollapsed = localStorage.getItem('sellerSidebarCollapsed') === 'true';
        if (isCollapsed) {
            sidebar.classList.add('collapsed');
            mainContent.classList.add('expanded');
        }
    }
});
