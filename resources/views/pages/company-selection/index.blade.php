{{-- @php
$customizerHidden = "customizer-hide";
@endphp

@extends("layouts/layoutMaster")

@section("title", "Select Company")

@section("vendor-style")
@vite([
//sweetalert2
'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss',
])
@endsection

@section("page-style")

@endsection

@section("vendor-script")
@vite([
//sweetalert2
'resources/assets/vendor/libs/sweetalert2/sweetalert2.js',
])
@endsection

@section("page-script")
<script>
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
  selectCompany();
  (() => {})();
});
</script>
@endsection --}}

{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Selection - ERP System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-purple: #6366f1;
            --secondary-purple: #818cf8;
            --light-purple: #c7d2fe;
            --dark-bg: #1e293b;
            --card-bg: #ffffff;
            --text-dark: #0f172a;
            --text-muted: #64748b;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding-top: 76px;
        }

        .navbar {
            background: linear-gradient(90deg, #6366f1 0%, #8b5cf6 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-brand .logo {
            background: white;
            color: var(--primary-purple);
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 1.2rem;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: white !important;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 6px;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            border-radius: 8px;
        }

        .dropdown-item:hover {
            background: var(--light-purple);
            color: var(--primary-purple);
        }

        /* Company Selection Modal */
        .company-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1050;
            padding: 1rem;
        }

        .company-modal {
            background: white;
            border-radius: 16px;
            width: 100%;
            max-width: 700px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            animation: modalSlideIn 0.3s ease;
        }

        @keyframes modalSlideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header-custom {
            background: linear-gradient(135deg, #f8f9ff 0%, #e9ecff 100%);
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .modal-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
            text-align: center;
        }

        .search-container {
            padding: 1.5rem 2rem 1rem;
            background: #1a1d2e;
        }

        .search-input {
            width: 100%;
            padding: 0.75rem 1rem;
            background: #252a3d;
            border: 1px solid #3d4354;
            border-radius: 8px;
            color: white;
            font-size: 0.95rem;
            outline: none;
            transition: all 0.3s ease;
        }

        .search-input::placeholder {
            color: #8b92a8;
        }

        .search-input:focus {
            background: #2a3044;
            border-color: var(--primary-purple);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .company-list-container {
            max-height: 400px;
            overflow-y: auto;
            padding: 0;
        }

        .company-list-container::-webkit-scrollbar {
            width: 8px;
        }

        .company-list-container::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        .company-list-container::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .company-list-container::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .company-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 2rem;
            border-bottom: 1px solid #e2e8f0;
            cursor: pointer;
            transition: all 0.2s ease;
            background: white;
        }

        .company-item:hover {
            background: #f8fafc;
        }

        .company-item.selected {
            background: linear-gradient(90deg, #eef2ff 0%, #e0e7ff 100%);
            border-left: 4px solid var(--primary-purple);
        }

        .company-item.selected .company-number {
            background: var(--primary-purple);
            color: white;
        }

        .company-item-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .company-number {
            width: 32px;
            height: 32px;
            background: #f1f5f9;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #64748b;
            font-size: 0.9rem;
        }

        .company-name {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .year-badge {
            background: var(--primary-purple);
            color: white;
            padding: 0.35rem 0.85rem;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .modal-footer-custom {
            padding: 1.25rem 2rem;
            border-top: 1px solid #e2e8f0;
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            background: #f8fafc;
        }

        .btn-custom {
            padding: 0.65rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-create {
            background: var(--primary-purple);
            color: white;
        }

        .btn-create:hover {
            background: #4f46e5;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        .btn-close-modal {
            background: #6b7280;
            color: white;
        }

        .btn-close-modal:hover {
            background: #4b5563;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #cbd5e1;
        }

        .keyboard-hint {
            font-size: 0.8rem;
            color: #94a3b8;
            text-align: center;
            padding: 0.5rem;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <div class="logo">m</div>
                <span>ERP System</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="background: white;">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#" id="showCompanyModal"><i class="fas fa-building me-2"></i>Companies</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-cog me-2"></i>Setup
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-users me-2"></i>User Management</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-shield-alt me-2"></i>Security Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-database me-2"></i>Backup & Restore</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-plus-circle me-2"></i>Company Create</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-sliders-h me-2"></i>Configuration
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-palette me-2"></i>Theme Settings</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-globe me-2"></i>Localization</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-bell me-2"></i>Notifications</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-shield me-2"></i>Administration
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-chart-line me-2"></i>System Analytics</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-key me-2"></i>API Keys</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-file-alt me-2"></i>Audit Logs</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-tools me-2"></i>System Maintenance</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-user-circle me-2"></i>Profile</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Company Selection Modal -->
    <div class="company-modal-overlay" id="companyModal">
        <div class="company-modal">
            <div class="modal-header-custom">
                <h2 class="modal-title">Company List</h2>
            </div>
            
            <div class="search-container">
                <input type="text" class="search-input" id="searchInput" placeholder="Search Company (Press / to focus)" autofocus>
            </div>

            <div class="company-list-container" id="companyList">
                <div class="company-item" data-company="Mahakali S">
                    <div class="company-item-left">
                        <div class="company-number">1</div>
                        <div class="company-name">Mahakali S</div>
                    </div>
                    <span class="year-badge">1 Year</span>
                </div>
                
                <div class="company-item" data-company="Corporation">
                    <div class="company-item-left">
                        <div class="company-number">2</div>
                        <div class="company-name">Corporation</div>
                    </div>
                    <span class="year-badge">1 Year</span>
                </div>
                
                <div class="company-item" data-company="Bhavana">
                    <div class="company-item-left">
                        <div class="company-number">3</div>
                        <div class="company-name">Bhavana</div>
                    </div>
                    <span class="year-badge">1 Year</span>
                </div>
                
                <div class="company-item" data-company="Ganesh Trading">
                    <div class="company-item-left">
                        <div class="company-number">4</div>
                        <div class="company-name">Ganesh Trading</div>
                    </div>
                    <span class="year-badge">1 Year</span>
                </div>

                <div class="company-item" data-company="Tech Solutions Ltd">
                    <div class="company-item-left">
                        <div class="company-number">5</div>
                        <div class="company-name">Tech Solutions Ltd</div>
                    </div>
                    <span class="year-badge">2 Years</span>
                </div>

                <div class="company-item" data-company="Retail Innovations">
                    <div class="company-item-left">
                        <div class="company-number">6</div>
                        <div class="company-name">Retail Innovations</div>
                    </div>
                    <span class="year-badge">1 Year</span>
                </div>

                <div class="company-item" data-company="Manufacturing Hub">
                    <div class="company-item-left">
                        <div class="company-number">7</div>
                        <div class="company-name">Manufacturing Hub</div>
                    </div>
                    <span class="year-badge">3 Years</span>
                </div>
            </div>

            <div class="keyboard-hint">
                Use <strong>↑↓</strong> arrow keys to navigate • <strong>Enter</strong> to select • <strong>/</strong> to search • <strong>Esc</strong> to close
            </div>

            <div class="modal-footer-custom">
                <button class="btn-custom btn-create">
                    <i class="fas fa-plus-circle"></i>
                    Create
                </button>
                <button class="btn-custom btn-close-modal" id="closeModal">
                    Close
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        const modal = document.getElementById('companyModal');
        const searchInput = document.getElementById('searchInput');
        const companyList = document.getElementById('companyList');
        const companyItems = document.querySelectorAll('.company-item');
        let selectedIndex = -1;
        let visibleItems = Array.from(companyItems);

        // Show modal on page load
        window.addEventListener('load', () => {
            searchInput.focus();
        });

        // Close modal
        document.getElementById('closeModal').addEventListener('click', () => {
            modal.style.display = 'none';
        });

        // Show modal when clicking Companies menu
        document.getElementById('showCompanyModal').addEventListener('click', (e) => {
            e.preventDefault();
            modal.style.display = 'flex';
            searchInput.focus();
        });

        // Search functionality
        searchInput.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();
            visibleItems = [];
            
            companyItems.forEach(item => {
                const companyName = item.dataset.company.toLowerCase();
                if (companyName.includes(searchTerm)) {
                    item.style.display = 'flex';
                    visibleItems.push(item);
                } else {
                    item.style.display = 'none';
                }
            });

            // Reset selection
            selectedIndex = -1;
            companyItems.forEach(item => item.classList.remove('selected'));

            // Show empty state if no results
            if (visibleItems.length === 0) {
                if (!document.querySelector('.empty-state')) {
                    companyList.innerHTML += `
                        <div class="empty-state">
                            <i class="fas fa-search"></i>
                            <p>No companies found matching "${e.target.value}"</p>
                        </div>
                    `;
                }
            } else {
                const emptyState = document.querySelector('.empty-state');
                if (emptyState) emptyState.remove();
            }
        });

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            // Focus search on '/' key
            if (e.key === '/' && document.activeElement !== searchInput) {
                e.preventDefault();
                searchInput.focus();
                return;
            }

            // Close modal on Escape
            if (e.key === 'Escape') {
                modal.style.display = 'none';
                return;
            }

            // Arrow key navigation
            if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                e.preventDefault();
                
                if (visibleItems.length === 0) return;

                // Remove previous selection
                if (selectedIndex >= 0 && visibleItems[selectedIndex]) {
                    visibleItems[selectedIndex].classList.remove('selected');
                }

                // Update selected index
                if (e.key === 'ArrowDown') {
                    selectedIndex = (selectedIndex + 1) % visibleItems.length;
                } else {
                    selectedIndex = selectedIndex <= 0 ? visibleItems.length - 1 : selectedIndex - 1;
                }

                // Add new selection
                visibleItems[selectedIndex].classList.add('selected');
                
                // Scroll into view
                visibleItems[selectedIndex].scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            }

            // Select on Enter
            if (e.key === 'Enter' && selectedIndex >= 0 && visibleItems[selectedIndex]) {
                const companyName = visibleItems[selectedIndex].dataset.company;
                alert(`Opening dashboard for: ${companyName}`);
                modal.style.display = 'none';
            }
        });

        // Click to select
        companyItems.forEach((item, index) => {
            item.addEventListener('click', () => {
                const companyName = item.dataset.company;
                alert(`Opening dashboard for: ${companyName}`);
                modal.style.display = 'none';
            });

            // Mouse hover selection
            item.addEventListener('mouseenter', () => {
                companyItems.forEach(i => i.classList.remove('selected'));
                item.classList.add('selected');
                selectedIndex = visibleItems.indexOf(item);
            });
        });

        // Close modal on overlay click
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });
    </script>
</body>
</html> --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP Dashboard - Company Selection</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #3b82f6; /* Modern Blue */
            --secondary-blue: #60a5fa;
            --light-blue: #eff6ff;
            --dark-bg: #1f2937; /* Darker background for navbar */
            --card-bg: #ffffff;
            --text-dark: #111827;
            --text-muted: #6b7280;
            --border-color: #e5e7eb;
        }

        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%); /* Light, subtle background */
            min-height: 100vh;
            padding-top: 76px;
        }

        /* --- Navbar Professional Refinements (Kept) --- */
        .navbar {
            background: var(--dark-bg);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            padding: 0.75rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.6rem;
            color: white !important;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-brand .logo {
            background: var(--primary-blue);
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 1.1rem;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            transition: all 0.2s ease;
            border-radius: 6px;
        }

        .nav-link:hover {
            color: white !important;
            background: rgba(255, 255, 255, 0.1);
        }

        .main-content {
            padding: 2rem 1rem;
            max-width: 900px; /* Constrain width for better focus */
            margin: 0 auto;
        }

        /* --- Company Selection Card (Replaces Modal) --- */
        .company-card {
            background: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .card-header-custom {
            background: var(--primary-blue);
            color: white;
            padding: 1.5rem 2rem;
            text-align: center;
        }

        .card-title-custom {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .search-container {
            padding: 1rem 2rem;
            background: #f9fafb;
            border-bottom: 1px solid var(--border-color);
        }

        .search-input {
            width: 100%;
            padding: 0.75rem 1rem;
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-dark);
            font-size: 0.95rem;
            outline: none;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .search-input:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .company-list-container {
            max-height: 500px; /* Increased height for page display */
            overflow-y: auto;
            padding: 0;
        }

        .company-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 2rem;
            border-bottom: 1px solid var(--border-color);
            cursor: pointer;
            transition: all 0.2s ease;
            background: white;
        }

        .company-item:last-child {
            border-bottom: none;
        }

        .company-item:hover {
            background: var(--light-blue);
        }

        .company-item.selected {
            background: var(--light-blue);
            box-shadow: inset 3px 0 0 0 var(--primary-blue);
        }

        .company-item.selected .company-name {
            color: var(--primary-blue);
            font-weight: 700;
        }

        .company-item-left {
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }

        .company-icon {
            color: var(--primary-blue);
            font-size: 1.2rem;
            width: 20px; /* Ensures alignment */
            text-align: center;
        }

        .company-name {
            font-size: 1rem;
            font-weight: 500;
            color: var(--text-dark);
        }

        .year-badge {
            background: #f3f4f6;
            color: var(--text-muted);
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid var(--border-color);
        }
        
        .company-item.selected .year-badge {
            background: var(--primary-blue);
            color: white;
            border-color: var(--primary-blue);
        }

        .card-footer-custom {
            padding: 1rem 2rem;
            border-top: 1px solid var(--border-color);
            display: flex;
            gap: 1rem;
            justify-content: space-between;
            align-items: center;
            background: #f9fafb;
        }
        
        .btn-create {
            background: var(--primary-blue);
            color: white;
            padding: 0.6rem 1.25rem;
            border-radius: 6px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.95rem;
        }

        .btn-create:hover {
            background: #2563eb;
            box-shadow: 0 4px 10px rgba(59, 130, 246, 0.4);
        }

        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--text-muted);
            background: white;
        }

        .empty-state i {
            font-size: 2.5rem;
            margin-bottom: 0.75rem;
            color: #d1d5db;
        }

        /* Keyboard hint styling remains the same */
        .keyboard-hint {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        .keyboard-hint strong {
            background: white;
            padding: 0.15rem 0.4rem;
            border-radius: 4px;
            border: 1px solid var(--border-color);
            box-shadow: 0 1px 0 rgba(0,0,0,0.1);
            font-family: monospace;
            font-weight: 600;
            margin: 0 2px;
            color: var(--text-dark);
        }

    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <div class="logo"><i class="fas fa-cubes"></i></div>
                <span>ERP Suite</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="background: white;">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#"><i class="fas fa-briefcase me-2"></i>Select Company</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-cogs me-2"></i>Setup
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-users-cog me-2"></i>User & Roles</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-shield-alt me-2"></i>Security Policy</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-chart-bar me-2"></i>Financial Years</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-sliders-h me-2"></i>Admin
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-history me-2"></i>Audit Logs</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-tools me-2"></i>System Utilities</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user-circle me-2"></i>My Profile</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="company-card">
            <div class="card-header-custom">
                <h2 class="card-title-custom">
                    <i class="fas fa-list-alt"></i> Available ERP Companies
                </h2>
            </div>
            
            <div class="search-container">
                <input type="text" class="search-input" id="searchInput" placeholder="Search Company by Name or ID (Start typing)">
            </div>

            <div class="company-list-container" id="companyList">
                </div>

            <div class="card-footer-custom">
                <div class="keyboard-hint">
                    Use <strong>↑↓</strong> arrow keys to navigate • <strong>Enter</strong> to select
                </div>
                <button class="btn-create" onclick="alert('Navigating to New Company Creation form.')">
                    <i class="fas fa-plus-circle"></i>
                    Create New Company
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        // --- DATA LAYER (Simulating API Response) ---
        const companyData = [
            { id: 101, name: "Mahakali S Corp", financialYear: "1 Year", icon: "warehouse" },
            { id: 102, name: "Global Systems Corporation", financialYear: "1 Year", icon: "globe" },
            { id: 103, name: "Bhavana Enterprises", financialYear: "1 Year", icon: "factory" },
            { id: 104, name: "Ganesh Trading Co.", financialYear: "1 Year", icon: "truck-loading" },
            { id: 105, name: "Tech Solutions Ltd", financialYear: "2 Years", icon: "laptop-code" },
            { id: 106, name: "Retail Innovations Group", financialYear: "1 Year", icon: "store" },
            { id: 107, name: "Manufacturing Hub Inc.", financialYear: "3 Years", icon: "industry" },
            { id: 108, name: "Zeta Financial Services", financialYear: "5 Years", icon: "chart-line" },
            { id: 109, name: "Alpha Marketing Agency", financialYear: "6 Months", icon: "bullhorn" },
            { id: 110, name: "Beta Construction & Dev", financialYear: "2 Years", icon: "hard-hat" },
            { id: 111, name: "Delta Logistics", financialYear: "1 Year", icon: "shipping-fast" },
            { id: 112, name: "Apex Consultancy", financialYear: "4 Years", icon: "handshake" },
            { id: 113, name: "Phoenix Energy", financialYear: "3 Years", icon: "solar-panel" },
        ];


        // --- DOM ELEMENTS & STATE ---
        const searchInput = document.getElementById('searchInput');
        const companyListContainer = document.getElementById('companyList');
        
        let visibleItems = [];
        let selectedIndex = -1;

        // --- CORE FUNCTIONS ---

        /**
         * Renders the company list based on the provided array.
         * @param {Array<Object>} companies - The array of company objects to render.
         */
        function renderCompanyList(companies) {
            companyListContainer.innerHTML = ''; // Clear previous list
            visibleItems = []; // Reset visible items array
            
            if (companies.length === 0) {
                companyListContainer.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-search"></i>
                        <p class="mb-0">No companies found matching your search.</p>
                        <p class="mt-1">Please refine your search terms.</p>
                    </div>
                `;
                selectedIndex = -1;
                return;
            }

            companies.forEach((company) => {
                const item = document.createElement('div');
                item.className = 'company-item';
                item.setAttribute('data-company-id', company.id);
                item.setAttribute('data-company-name', company.name);

                item.innerHTML = `
                    <div class="company-item-left">
                        <div class="company-icon"><i class="fas fa-${company.icon}"></i></div>
                        <div>
                            <div class="company-name">${company.name}</div>
                        </div>
                    </div>
                    <span class="year-badge">${company.financialYear}</span>
                `;

                // Add click listener
                item.addEventListener('click', () => selectCompany(item));
                
                // Add mouse enter listener for navigation sync
                item.addEventListener('mouseenter', () => {
                    updateSelection(visibleItems.indexOf(item), false); // Select without scrolling
                });

                companyListContainer.appendChild(item);
                visibleItems.push(item);
            });
            
            // Set first item as selected after render
            if (visibleItems.length > 0) {
                updateSelection(0, false); // Select first item, don't scroll
            }
        }
        
        /**
         * Filters the company list based on the search term.
         */
        function filterCompanies() {
            const searchTerm = searchInput.value.toLowerCase();
            const filtered = companyData.filter(company => 
                company.name.toLowerCase().includes(searchTerm) || 
                String(company.id).includes(searchTerm)
            );
            renderCompanyList(filtered);
        }

        /**
         * Performs the selection action (e.g., navigating to the company dashboard).
         * @param {HTMLElement} companyItem - The DOM element of the selected company.
         */
        function selectCompany(companyItem) {
            const companyName = companyItem.getAttribute('data-company-name');
            const companyId = companyItem.getAttribute('data-company-id');
            alert(`ERP Login Success! Navigating to dashboard for: ${companyName} (ID: ${companyId})`);
            // In a real application, you would redirect here: window.location.href = `/dashboard?company=${companyId}`;
        }

        /**
         * Updates the keyboard selection state.
         * @param {number} newIndex - The index to select.
         * @param {boolean} shouldScroll - Whether to scroll the item into view.
         */
        function updateSelection(newIndex, shouldScroll = true) {
            if (visibleItems.length === 0) return;

            // Remove selection from old item
            if (selectedIndex >= 0 && visibleItems[selectedIndex]) {
                visibleItems[selectedIndex].classList.remove('selected');
            }

            // Calculate new index (looping logic)
            if (newIndex < 0) {
                selectedIndex = visibleItems.length - 1;
            } else if (newIndex >= visibleItems.length) {
                selectedIndex = 0;
            } else {
                selectedIndex = newIndex;
            }

            // Add selection to new item
            visibleItems[selectedIndex].classList.add('selected');
            
            // Scroll into view if requested
            if (shouldScroll) {
                visibleItems[selectedIndex].scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            }
        }


        // --- EVENT LISTENERS ---

        // 1. Initial list render and focus on load
        window.addEventListener('load', () => {
            renderCompanyList(companyData);
            searchInput.focus();
        });

        // 2. Search input listener
        searchInput.addEventListener('input', filterCompanies);

        // 3. Global Keyboard Navigation
        document.addEventListener('keydown', (e) => {
            // Arrow key navigation
            if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                e.preventDefault();
                
                // If search is focused, move focus/selection to the list
                if (document.activeElement === searchInput && visibleItems.length > 0) {
                    searchInput.blur();
                    const direction = e.key === 'ArrowDown' ? 1 : 0; // Down selects first (index 0), Up selects last
                    updateSelection(direction === 1 ? 0 : visibleItems.length - 1);
                    return;
                }
                
                // Navigate within the list
                if (visibleItems.length > 0) {
                    const direction = e.key === 'ArrowDown' ? 1 : -1;
                    updateSelection(selectedIndex + direction);
                }
            }

            // Select on Enter
            if (e.key === 'Enter' && selectedIndex >= 0 && visibleItems[selectedIndex]) {
                e.preventDefault();
                selectCompany(visibleItems[selectedIndex]);
            }
            
            // Focus search on '/' key
            if (e.key === '/' && document.activeElement !== searchInput) {
                e.preventDefault();
                searchInput.focus();
            }
        });
    </script>
</body>
</html>